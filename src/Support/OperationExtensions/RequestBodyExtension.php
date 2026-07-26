<?php

namespace AliAslani\Scramble\Support\OperationExtensions;

use AliAslani\Scramble\Extensions\OperationExtension;
use AliAslani\Scramble\GeneratorConfig;
use AliAslani\Scramble\Scramble;
use AliAslani\Scramble\Support\ContainerUtils;
use AliAslani\Scramble\Support\Factories\JsonApiQueryParameterFactory;
use AliAslani\Scramble\Support\Generator\Combined\AllOf;
use AliAslani\Scramble\Support\Generator\Operation;
use AliAslani\Scramble\Support\Generator\Parameter;
use AliAslani\Scramble\Support\Generator\Reference;
use AliAslani\Scramble\Support\Generator\RequestBodyObject;
use AliAslani\Scramble\Support\Generator\Schema;
use AliAslani\Scramble\Support\Generator\Types\ObjectType;
use AliAslani\Scramble\Support\Generator\Types\Type;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\OperationExtensions\ParameterExtractor\ParameterExtractor;
use AliAslani\Scramble\Support\OperationExtensions\RulesExtractor\DeepParametersMerger;
use AliAslani\Scramble\Support\OperationExtensions\RulesExtractor\ParametersExtractionResult;
use AliAslani\Scramble\Support\OperationExtensions\RulesExtractor\QueryParametersConverter;
use AliAslani\Scramble\Support\RouteInfo;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

class RequestBodyExtension extends OperationExtension
{
    const HTTP_METHODS_WITHOUT_REQUEST_BODY = ['get', 'delete', 'head'];

    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        $description = Str::of($routeInfo->phpDoc()->getAttribute('description') ?: ''); // @phpstan-ignore argument.type

        /** @var Collection<int, ParametersExtractionResult> $rulesResults */
        $rulesResults = collect();

        try {
            $rulesResults = collect($this->extractParameters($operation, $routeInfo));
        } catch (Throwable $exception) {
            if (Scramble::shouldThrowOnError()) {
                throw $exception;
            }
            $description = $description->append('⚠️ Cannot generate request documentation: '.$exception->getMessage());
        }

        // Only set summary and description from PHPDoc if they haven't been set by other extensions (e.g., Endpoint attribute)
        if (empty($operation->summary)) {
            $operation->summary(Str::of($routeInfo->phpDoc()->getAttribute('summary') ?: '')->rtrim('.'));  // @phpstan-ignore argument.type
        }

        if (empty($operation->description)) {
            $operation->description($description);
        }

        $allParams = $rulesResults
            ->flatMap(fn ($p) => $p->parameters)
            ->unique(fn ($p) => "$p->name.$p->in")
            ->values()
            ->all();

        if (empty($allParams)) {
            return;
        }

        if (in_array($operation->method, static::HTTP_METHODS_WITHOUT_REQUEST_BODY)) {
            $operation->addParameters($this->prepareQueryParams($allParams));

            return;
        }

        [$nonBodyParams, $bodyParams] = array_map(
            fn ($c) => $c->all(),
            collect($allParams)
                ->partition(fn (Parameter $p) => $p->in !== 'body' || $p->getAttribute('isInQuery') || $p->getAttribute('nonBody'))
                ->all(),
        );

        $operation->addParameters($this->prepareQueryParams($nonBodyParams));

        if (! $bodyParams) {
            return;
        }

        [$schemaResults, $schemalessResults] = $rulesResults->partition('schemaName')->all();
        $schemalessResults = collect([$this->mergeSchemalessRulesResults($schemalessResults->values())]);

        $schemas = $schemaResults->merge($schemalessResults)
            ->map(function (ParametersExtractionResult $r) use ($nonBodyParams) {
                $qpNames = collect($nonBodyParams)->keyBy(fn ($p) => "$p->name.$p->in");

                $r->parameters = collect($r->parameters)->filter(fn ($p) => ! $qpNames->has("$p->name.$p->in"))->values()->all();

                return $r;
            })
            ->filter(fn (ParametersExtractionResult $r) => count($r->parameters) || $r->schemaName)
            ->map($this->makeSchemaFromResults(...));

        if ($schemas->isEmpty()) {
            return;
        }

        $schema = $this->makeComposedRequestBodySchema($schemas);
        if (! $schema instanceof Reference) {
            $schema = Schema::fromType($schema);
        }

        $operation->addRequestBodyObject(
            RequestBodyObject::make()
                ->setContent($this->getMediaType($operation, $routeInfo, $allParams), $schema)
                ->required($this->isSchemaRequired($schema))
        );
    }

    protected function isSchemaRequired(Reference|Schema $schema): bool
    {
        $schema = $schema instanceof Reference
            ? $schema->resolve()
            : $schema;

        $type = $schema instanceof Schema ? $schema->type : $schema;

        if ($type instanceof ObjectType) {
            return count($type->required) > 0;
        }

        return false;
    }

    protected function makeSchemaFromResults(ParametersExtractionResult $result): Type
    {
        $requestBodySchema = Schema::createFromParameters(
            $parameters = $this->unescapeEscapedDotNamedParameters($this->convertDotNamedParamsToComplexStructures($result->parameters))
        );

        if (count($parameters) === 1 && $parameters[0]->name === '*' && $parameters[0]->schema) {
            $requestBodySchema->type = $parameters[0]->schema->type;
        }

        $this->attachFakeExamplesToType($requestBodySchema->type);

        if (! $result->schemaName) {
            return $requestBodySchema->type;
        }

        $components = $this->openApiTransformer->getComponents();
        if (! $components->hasSchema($result->schemaName)) {
            $requestBodySchema->type->setDescription($result->description ?: '');

            $components->addSchema($result->schemaName, $requestBodySchema);
        }

        return new Reference('schemas', $result->schemaName, $components);
    }

    private function attachFakeExamplesToType(Type $type, string $name = ''): void
    {
        if ($type instanceof ObjectType) {
            foreach ($type->properties as $propName => $propType) {
                if ($propType instanceof Type) {
                    $this->attachFakeExamplesToType($propType, (string) $propName);
                }
            }

            return;
        }

        if (! ($type->example instanceof \AliAslani\Scramble\Support\Generator\MissingValue)) {
            return;
        }

        $faker = function_exists('fake') ? fake() : (\class_exists('\Faker\Factory') ? \Faker\Factory::create() : null);

        $lowerName = strtolower($name);
        $exampleValue = null;

        // Foreign Key Database ID Resolution Strategy (e.g. city_id -> DB table 'cities')
        if (str_ends_with($lowerName, '_id')) {
            $tableName = \Illuminate\Support\Str::plural(\Illuminate\Support\Str::beforeLast($lowerName, '_id'));
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                    $id = \Illuminate\Support\Facades\DB::table($tableName)->value('id');
                    if ($id !== null) {
                        $exampleValue = $id;
                    }
                }
            } catch (\Throwable $e) {
            }
            if ($exampleValue === null) {
                $exampleValue = $faker ? $faker->numberBetween(1, 20) : 1;
            }
        } elseif (str_contains($lowerName, 'email')) {
            $exampleValue = $faker ? $faker->safeEmail() : 'user@example.com';
        } elseif (str_contains($lowerName, 'password')) {
            $exampleValue = $faker ? $faker->password(8, 16) : 'secret123';
        } elseif ($lowerName === 'name' || str_contains($lowerName, 'first_name') || str_contains($lowerName, 'last_name')) {
            $exampleValue = $faker ? $faker->name() : 'John Doe';
        } elseif (str_contains($lowerName, 'phone') || str_contains($lowerName, 'mobile')) {
            $exampleValue = $faker ? $faker->phoneNumber() : '09123456789';
        } elseif (str_contains($lowerName, 'title')) {
            $exampleValue = $faker ? $faker->sentence(3) : 'Sample Title';
        } elseif (str_contains($lowerName, 'url') || str_contains($lowerName, 'link')) {
            $exampleValue = $faker ? $faker->url() : 'https://example.com';
        } elseif ($type->type === 'integer' || $type->type === 'number') {
            $exampleValue = $faker ? $faker->numberBetween(1, 100) : 1;
        } elseif ($type->type === 'boolean') {
            $exampleValue = true;
        } elseif ($type->type === 'string') {
            $exampleValue = $faker ? $faker->word() : 'sample';
        }

        if ($exampleValue !== null) {
            $type->example($exampleValue);
        }
    }

    /**
     * @param  Collection<int, Type>  $schemas
     */
    protected function makeComposedRequestBodySchema(Collection $schemas): Type
    {
        if ($schemas->count() === 1) {
            return $schemas->first(); // @phpstan-ignore return.type
        }

        return (new AllOf)->setItems($schemas->all());
    }

    /**
     * @param  Collection<int, ParametersExtractionResult>  $schemalessResults
     */
    protected function mergeSchemalessRulesResults(Collection $schemalessResults): ParametersExtractionResult
    {
        return new ParametersExtractionResult(
            parameters: $this->convertDotNamedParamsToComplexStructures($schemalessResults->values()->flatMap->parameters->unique(fn ($p) => "$p->name.$p->in")->values()->all()),
        );
    }

    /**
     * @param  Parameter[]  $params
     * @return Parameter[]
     */
    protected function prepareQueryParams(array $params): array
    {
        return $this->unescapeEscapedDotNamedParameters(
            $this->config->get('flatten_deep_query_parameters', true)
                ? $this->convertDotNamedParamsToFlatQueryParams($params)
                : $this->convertDotNamedParamsToComplexStructures($params)
        );
    }

    /**
     * @param  Parameter[]  $params
     * @return Parameter[]
     */
    protected function convertDotNamedParamsToComplexStructures(array $params): array
    {
        return (new DeepParametersMerger(collect($params)))->handle();
    }

    /**
     * @param  Parameter[]  $params
     * @return Parameter[]
     */
    protected function convertDotNamedParamsToFlatQueryParams(array $params): array
    {
        return (new QueryParametersConverter(collect($params)))->handle();
    }

    /**
     * @param  Parameter[]  $params
     * @return Parameter[]
     */
    protected function unescapeEscapedDotNamedParameters(array $params): array
    {
        return array_map(fn ($p) => tap($p, fn (Parameter $p) => $p->setName(Str::replace('\\.', '.', $p->name))), $params);
    }

    /**
     * @param  Parameter[]  $bodyParams
     */
    protected function getMediaType(Operation $operation, RouteInfo $routeInfo, array $bodyParams): string
    {
        if (
            ($mediaTags = $routeInfo->phpDoc()->getTagsByName('@requestMediaType'))
            && ($mediaType = trim(Arr::first($mediaTags)->value->value ?? null))
        ) {
            return $mediaType;
        }

        $jsonMediaType = 'application/json';

        if ($operation->method === 'get') {
            return $jsonMediaType;
        }

        return $this->hasBinary($bodyParams) ? 'multipart/form-data' : $jsonMediaType;
    }

    /**
     * @param  Parameter[]  $bodyParams
     */
    protected function hasBinary(array $bodyParams): bool
    {
        return collect($bodyParams)->contains(function (Parameter $parameter) {
            // @todo: Use OpenApi document tree walker when ready
            $parameterString = json_encode($parameter->toArray(), JSON_THROW_ON_ERROR);

            return Str::contains($parameterString, '"contentMediaType":"application\/octet-stream"');
        });
    }

    /**
     * @return ParametersExtractionResult[]
     */
    private function extractParameters(Operation $operation, RouteInfo $routeInfo): array
    {
        $result = [];
        foreach ($this->config->parametersExtractors->all() as $extractorClass) {
            /** @var ParameterExtractor $extractor */
            $extractor = ContainerUtils::makeContextable($extractorClass, [
                GeneratorConfig::class => $this->config,
                TypeTransformer::class => $this->openApiTransformer,
                Operation::class => $operation,
                JsonApiQueryParameterFactory::class => new JsonApiQueryParameterFactory(
                    arraySerialization: $this->config->jsonApi->arraySerialization,
                ),
            ]);

            $result = $extractor->handle($routeInfo, $result);
        }

        return $result;
    }
}
