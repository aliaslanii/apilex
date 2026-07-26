<?php

namespace AliAslani\Scramble;

use AliAslani\Scramble\Attributes\Api;
use AliAslani\Scramble\Attributes\ExcludeAllRoutesFromDocs;
use AliAslani\Scramble\Attributes\ExcludeRouteFromDocs;
use AliAslani\Scramble\Configuration\SecurityDocumentationContext;
use AliAslani\Scramble\Contracts\DocumentTransformer;
use AliAslani\Scramble\Exceptions\RouteAware;
use AliAslani\Scramble\OpenApiVisitor\SchemaEnforceVisitor;
use AliAslani\Scramble\Support\ContainerUtils;
use AliAslani\Scramble\Support\Generator\Components;
use AliAslani\Scramble\Support\Generator\InfoObject;
use AliAslani\Scramble\Support\Generator\OpenApi;
use AliAslani\Scramble\Support\Generator\Operation;
use AliAslani\Scramble\Support\Generator\Path;
use AliAslani\Scramble\Support\Generator\Reference;
use AliAslani\Scramble\Support\Generator\Server;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\Generator\UniqueNameOptions;
use AliAslani\Scramble\Support\Generator\UniqueNamesOptionsCollection;
use AliAslani\Scramble\Support\OperationBuilder;
use AliAslani\Scramble\Support\RouteInfo;
use AliAslani\Scramble\Support\ServerFactory;
use Closure;
use Illuminate\Routing\Route;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LogicException;
use ReflectionException;
use ReflectionMethod;
use Throwable;

class Generator
{
    public array $exceptions = [];

    protected bool $throwExceptions = true;

    public function __construct(
        private OperationBuilder $operationBuilder,
    ) {}

    public function setThrowExceptions(bool $throwExceptions): static
    {
        $this->throwExceptions = $throwExceptions;

        return $this;
    }

    public function __invoke(?GeneratorConfig $config = null)
    {
        $config ??= Scramble::getGeneratorConfig(Scramble::DEFAULT_API);

        $routes = $this->getRoutes($config);
        $config = $this->configureSecurityStrategy($routes, $config);

        $openApi = $this->makeOpenApi($config);
        $context = new OpenApiContext($openApi, $config);

        $typeTransformer = $this->buildTypeTransformer($context);

        $routes
            ->flatMap(function (Route $route, int $index) use ($openApi, $config, $typeTransformer) {
                try {
                    $operations = $this->routeToOperations($openApi, $route, $config, $typeTransformer);

                    foreach ($operations as $i => $operation) {
                        if ($route->getAction('uses') instanceof Closure) {
                            $operation->setAttribute('isClosure', true);
                        }

                        $operation->setAttribute('index', $index + $i);
                    }

                    return $operations;
                } catch (Throwable $e) {
                    if ($e instanceof RouteAware) {
                        $e->setRoute($route);
                    }

                    if (config('app.debug', false)) {
                        $method = implode('|', $route->methods());
                        $action = $route->getAction('uses');
                        if ($action instanceof Closure) {
                            $action = '{closure}';
                        }

                        dump("Error when analyzing route '$method $route->uri' ($action): {$e->getMessage()} – ".($e->getFile().' on line '.$e->getLine()));
                        logger()->error("Error when analyzing route '$method $route->uri' ($action): {$e->getMessage()} – ".($e->getFile().' on line '.$e->getLine()));
                    }

                    throw $e;
                }
            })
            ->filter()
            ->sortBy($this->createOperationsSorter())
            ->each(fn (Operation $operation) => $openApi->addPath(
                Path::make(
                    $config->apiPath()->stripPrefix($operation->path)
                )->addOperation($operation)
            ))
            ->toArray();

        $this->setUniqueOperationId($openApi);

        $this->moveSameAlternativeServersToPath($openApi);

        foreach ($config->documentTransformers->all() as $openApiTransformer) {
            $openApiTransformer = is_callable($openApiTransformer)
                ? $openApiTransformer
                : ContainerUtils::makeContextable($openApiTransformer, [
                    TypeTransformer::class => $typeTransformer,
                ]);

            if (is_callable($openApiTransformer)) {
                $openApiTransformer($openApi, $context);

                continue;
            }

            if ($openApiTransformer instanceof DocumentTransformer) {
                $openApiTransformer->handle($openApi, $context);

                continue;
            }

            // @phpstan-ignore deadCode.unreachable
            throw new InvalidArgumentException('(callable(OpenApi, OpenApiContext): void)|DocumentTransformer type for document transformer expected, received '.$openApiTransformer::class);
        }

        // Sort tags array so folder groups are listed before single/other tags in UI
        if (! empty($openApi->tags)) {
            usort($openApi->tags, function ($a, $b) {
                $nameA = is_object($a) ? ($a->name ?? '') : ($a['name'] ?? '');
                $nameB = is_object($b) ? ($b->name ?? '') : ($b['name'] ?? '');
                $isClosureA = $nameA === 'Other' || $nameA === '';
                $isClosureB = $nameB === 'Other' || $nameB === '';

                return ($isClosureA ? 1 : 0) <=> ($isClosureB ? 1 : 0) ?: strcmp($nameA, $nameB);
            });
        }

        return $openApi->toArray();
    }

    /**
     * @param  Collection<int, Route>  $routes
     */
    private function configureSecurityStrategy(Collection $routes, GeneratorConfig $config): GeneratorConfig
    {
        $strategy = $config->securityStrategy();

        if (! $strategy) {
            return $config;
        }

        return $strategy->configure(new SecurityDocumentationContext($routes, $config->cloneWithoutExposing()));
    }

    private function createOperationsSorter(): array
    {
        $defaultSortValue = fn (Operation $o) => $o->tags[0] ?? null;

        return [
            fn (Operation $a, Operation $b) => $a->getAttribute('groupWeight', INF) <=> $b->getAttribute('groupWeight', INF),
            fn (Operation $a, Operation $b) => $a->getAttribute('weight', INF) <=> $b->getAttribute('weight', INF),
            // Operations WITH tags (folder groups) come FIRST (0), operations WITHOUT tags or closures come LAST (1)
            fn (Operation $a, Operation $b) => (empty($a->tags) || $a->getAttribute('isClosure') ? 1 : 0) <=> (empty($b->tags) || $b->getAttribute('isClosure') ? 1 : 0),
            fn (Operation $a, Operation $b) => $defaultSortValue($a) <=> $defaultSortValue($b),
            fn (Operation $a, Operation $b) => $a->getAttribute('index', INF) <=> $b->getAttribute('index', INF),
        ];
    }

    private function makeOpenApi(GeneratorConfig $config)
    {
        $openApi = OpenApi::make('3.1.0')
            ->setComponents(new Components)
            ->setInfo(
                InfoObject::make($config->get('ui.title', $default = config('app.name')) ?: $default)
                    ->setVersion($config->get('info.version', '0.0.1'))
                    ->setDescription($config->get('info.description', ''))
            );

        [$defaultProtocol] = explode('://', url('/'));
        $servers = $config->get('servers') ?: [
            '' => ($domain = $config->get('api_domain'))
                ? $defaultProtocol.'://'.$domain.'/'.$config->apiPath()->serverPath()
                : $config->apiPath()->serverPath(),
        ];
        foreach ($servers as $description => $url) {
            $openApi->addServer(
                (new ServerFactory($config->serverVariables->all()))->make(url($url ?: '/'), $description)
            );
        }

        return $openApi;
    }

    /**
     * @return Collection<int, Route>
     */
    private function getRoutes(GeneratorConfig $config): Collection
    {
        return collect(RouteFacade::getRoutes())
            ->pipe(function (Collection $c) {
                $onlyRoutes = $c->filter(function (Route $route) {

                    if (! is_string($route->getAction('controller'))) {
                        return false;
                    }

                    if (! is_string($route->getAction('uses'))) {
                        return false;
                    }

                    try {
                        $reflection = new ReflectionMethod(...explode('@', $route->getAction('uses')));

                        if (str_contains($reflection->getDocComment() ?: '', '@only-docs')) {
                            return true;
                        }
                    } catch (Throwable) {
                    }

                    return false;
                });

                return $onlyRoutes->count() ? $onlyRoutes : $c;
            })
            ->filter(function (Route $route) {
                return ! ($name = $route->getAction('as')) || ! Str::startsWith($name, 'scramble');
            })
            ->filter($config->routes())
            ->filter(function (Route $route) use ($config) {
                if (! is_string($route->getAction('uses'))) {
                    return true;
                }

                try {
                    $reflection = new ReflectionMethod(...explode('@', $route->getAction('uses')));
                } catch (ReflectionException) {
                    /*
                     * If route is registered but route method doesn't exist, it will not be included
                     * in the resulting documentation.
                     */
                    return false;
                }

                if (count($reflection->getAttributes(ExcludeRouteFromDocs::class))) {
                    return false;
                }

                if (count($reflection->getDeclaringClass()->getAttributes(ExcludeAllRoutesFromDocs::class))) {
                    return false;
                }

                $apiNames = $this->getApiAttributeNames($reflection);
                if ($apiNames !== null && ! in_array($config->name, $apiNames, true)) {
                    return false;
                }

                return true;
            })
            ->values();
    }

    /**
     * @return list<string>|null `null` when the route has no #[Api] restriction
     */
    private function getApiAttributeNames(ReflectionMethod $reflection): ?array
    {
        $attributes = $reflection->getAttributes(Api::class);

        if (! count($attributes)) {
            $attributes = $reflection->getDeclaringClass()->getAttributes(Api::class);
        }

        if (! count($attributes)) {
            return null;
        }

        $apiNames = $attributes[0]->newInstance()->only;

        $this->ensureRegisteredApiNames($apiNames);

        return $apiNames;
    }

    /**
     * @param  list<string>  $apiNames
     */
    private function ensureRegisteredApiNames(array $apiNames): void
    {
        $registeredApis = array_keys(Scramble::getConfigurationsInstance()->all());

        foreach ($apiNames as $apiName) {
            if (! in_array($apiName, $registeredApis, true)) {
                throw new LogicException("$apiName API is not registered. Register the API using `Scramble::registerApi` first.");
            }
        }
    }

    private function buildTypeTransformer(OpenApiContext $context): TypeTransformer
    {
        return app()->make(TypeTransformer::class, [
            'context' => $context,
        ]);
    }

    /** @return Operation[] */
    private function routeToOperations(OpenApi $openApi, Route $route, GeneratorConfig $config, TypeTransformer $typeTransformer): array
    {
        $methods = array_map('strtolower', Arr::wrap(($config->operationMethodsResolver)($route)));

        $operations = [];
        foreach ($methods as $method) {
            $routeInfo = new RouteInfo($route, $method);

            $operation = $this->operationBuilder->build($routeInfo, $openApi, $config, $typeTransformer);

            $this->ensureSchemaTypes($route, $operation);

            $operations[] = $operation;
        }

        return $operations;
    }

    private function ensureSchemaTypes(Route $route, Operation $operation): void
    {
        if (! Scramble::getSchemaValidator()->hasRules()) {
            return;
        }

        [$traverser, $visitor] = $this->createSchemaEnforceTraverser($route);

        $traverser->traverse($operation, ['', 'paths', $operation->path, $operation->method]);
        $references = $visitor->popReferences();

        /** @var Reference $ref */
        foreach ($references as $ref) {
            if ($resolvedType = $ref->resolve()) {
                $traverser->traverse($resolvedType, ['', 'components', $ref->referenceType, $ref->getUniqueName()]);
            }
        }
    }

    private function createSchemaEnforceTraverser(Route $route)
    {
        $traverser = new OpenApiTraverser([$visitor = new SchemaEnforceVisitor($route, $this->throwExceptions, $this->exceptions)]);

        return [$traverser, $visitor];
    }

    private function moveSameAlternativeServersToPath(OpenApi $openApi)
    {
        foreach (collect($openApi->paths)->groupBy('path') as $pathsGroup) {
            if ($pathsGroup->isEmpty()) {
                continue;
            }

            $operations = collect($pathsGroup->pluck('operations')->flatten());

            $operationsHaveSameAlternativeServers = $operations->count()
                && $operations->every(fn (Operation $o) => count($o->servers))
                && $operations->unique(function (Operation $o) {
                    return collect($o->servers)->map(fn (Server $s) => $s->url)->join('.');
                })->count() === 1;

            if (! $operationsHaveSameAlternativeServers) {
                continue;
            }

            $pathsGroup->every->servers($operations->first()->servers);

            foreach ($operations as $operation) {
                $operation->servers([]);
            }
        }
    }

    private function setUniqueOperationId(OpenApi $openApi)
    {
        $names = new UniqueNamesOptionsCollection;

        $this->foreachOperation($openApi, function (Operation $operation) use ($names) {
            if ($operation->operationId) {
                return;
            }

            $names->push($operation->getAttribute('operationId')); // @phpstan-ignore argument.type
        });

        $this->foreachOperation($openApi, function (Operation $operation, $index) use ($names) {
            if ($operation->operationId) {
                return;
            }

            $name = $operation->getAttribute('operationId');
            if (! $name instanceof UniqueNameOptions) {
                return;
            }

            if (! $name->eloquent && $operation->getAttribute('isClosure')) {
                return;
            }

            $operation->setOperationId($names->getUniqueName($name, function (string $fallback) use ($index) {
                return "{$fallback}_{$index}";
            }));
        });
    }

    private function foreachOperation(OpenApi $openApi, callable $callback)
    {
        foreach (collect($openApi->paths)->groupBy('path') as $pathsGroup) {
            if ($pathsGroup->isEmpty()) {
                continue;
            }

            $operations = collect($pathsGroup->pluck('operations')->flatten());

            foreach ($operations as $index => $operation) {
                $callback($operation, $index);
            }
        }
    }
}
