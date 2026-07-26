<?php

namespace AliAslani\Scramble\Support\OperationExtensions\ParameterExtractor;

use AliAslani\Scramble\GeneratorConfig;
use AliAslani\Scramble\Reflection\ReflectionJsonApiResource;
use AliAslani\Scramble\Support\Factories\JsonApiQueryParameterFactory;
use AliAslani\Scramble\Support\Generator\Parameter;
use AliAslani\Scramble\Support\OperationExtensions\RulesExtractor\ParametersExtractionResult;
use AliAslani\Scramble\Support\RouteInfo;
use AliAslani\Scramble\Support\Type\Contracts\LiteralString;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\Literal\LiteralBooleanType;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\TemplateType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeWalker;
use AliAslani\Scramble\Support\TypeManagers\JsonApiResourceTypeManager;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class JsonApiResourceParametersExtractor implements ParameterExtractor
{
    public function __construct(
        private GeneratorConfig $config,
        private JsonApiQueryParameterFactory $queryParameterFactory,
        private JsonApiResourceTypeManager $jsonApiResourceTypeManager,
    ) {}

    public function handle(RouteInfo $routeInfo, array $parameterExtractionResults): array
    {
        if (! $returnType = $routeInfo->getActionType()?->getReturnType()) {
            return $parameterExtractionResults;
        }

        if (! $resourceType = $this->getResourceType($returnType)) {
            return $parameterExtractionResults;
        }

        $reflectionJsonApi = ReflectionJsonApiResource::createForClass($resourceType->name);

        $parameters = array_values(array_filter([
            $this->getIncludeParameter($reflectionJsonApi),
            ...$this->getAllIncludedSparseFieldsParameters($reflectionJsonApi, $resourceType),
        ]));

        if (! $parameters) {
            return $parameterExtractionResults;
        }

        return [
            ...$parameterExtractionResults,
            new ParametersExtractionResult(
                $parameters,
                sourceClass: $resourceType->name,
            ),
        ];
    }

    private function getIncludeParameter(ReflectionJsonApiResource $reflectionJsonApi): ?Parameter
    {
        $includes = $this->getAvailableRelations($reflectionJsonApi);

        if (! $includes) {
            return null;
        }

        return $this->queryParameterFactory->createEnumArray(
            name: 'include',
            values: $includes,
        );
    }

    /**
     * @return list<Parameter|null>
     */
    private function getAllIncludedSparseFieldsParameters(ReflectionJsonApiResource $reflectionJsonApi, Generic $resourceType): array
    {
        if ($this->shouldIgnoreFieldsAndIncludesInQueryString($resourceType)) {
            return [];
        }

        return [
            $this->getSparseFieldsParameter($reflectionJsonApi),
            ...array_map(
                fn ($rn) => $this->getSparseFieldsParameter(ReflectionJsonApiResource::createForClass($rn)),
                $this->getAvailableIncludeResourcesNames($reflectionJsonApi)
            ),
        ];
    }

    private function shouldIgnoreFieldsAndIncludesInQueryString(Generic $resourceType): bool
    {
        $usesQueryString = $this->jsonApiResourceTypeManager->getPropertyType($resourceType, 'usesRequestQueryString');

        return $usesQueryString instanceof LiteralBooleanType && $usesQueryString->value === false;
    }

    private function getSparseFieldsParameter(ReflectionJsonApiResource $reflectionJsonApi): ?Parameter
    {
        if (! $fields = $this->getAvailableFields($reflectionJsonApi)) {
            return null;
        }

        if (! $type = $this->getType($reflectionJsonApi)) {
            return null;
        }

        return $this->queryParameterFactory->createEnumArray(
            name: 'fields['.$type.']',
            values: $fields,
        );
    }

    /**
     * @todo Union
     */
    private function getResourceType(Type $type): ?Generic
    {
        if ($type instanceof TemplateType) {
            $type = $type->is;
        }
        if (! $type) {
            return null;
        }

        /** @var ObjectType|null $resourceType */
        $resourceType = (new TypeWalker)->first(
            $type,
            fn ($t) => $t instanceof ObjectType && $t->isInstanceOf(JsonApiResource::class),
        );

        if (! $resourceType) {
            return null;
        }

        return $this->jsonApiResourceTypeManager->normalizeType($resourceType);
    }

    /**
     * @return string[]
     */
    private function getAvailableRelations(ReflectionJsonApiResource $reflectionJsonApi): array
    {
        return array_map(
            fn ($r) => $r->name,
            $reflectionJsonApi->getNestedRelationshipItems($this->config->jsonApi->maxRelationshipDepth()),
        );
    }

    /**
     * @return list<string>
     */
    private function getAvailableIncludeResourcesNames(ReflectionJsonApiResource $reflectionJsonApi): array
    {
        return array_values(array_unique(array_map(
            fn ($r) => $r->resourceType->name,
            $reflectionJsonApi->getNestedRelationshipItems($this->config->jsonApi->maxRelationshipDepth()),
        )));
    }

    /**
     * @return string[]
     */
    private function getAvailableFields(ReflectionJsonApiResource $reflectionJsonApi): array
    {
        if (! $attributesType = $reflectionJsonApi->getAttributesType()) {
            return [];
        }

        $fields = [];
        foreach ($attributesType->items as $item) {
            if ($item->isNumericKey()) {
                continue;
            }
            $fields[] = $item->key;
        }

        return $fields;
    }

    private function getType(ReflectionJsonApiResource $reflectionJsonApi): ?string
    {
        $type = $reflectionJsonApi->getTypeType(new Generic($reflectionJsonApi->name, []));

        return $type instanceof LiteralString ? $type->getValue() : null;
    }
}
