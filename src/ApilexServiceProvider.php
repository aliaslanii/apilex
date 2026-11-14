<?php

namespace AliAslani\Apilex;

use AliAslani\Apilex\Configuration\GeneratorConfigCollection;
use AliAslani\Apilex\Configuration\OperationTransformers;
use AliAslani\Apilex\Console\Commands\AnalyzeDocumentation;
use AliAslani\Apilex\Console\Commands\CacheDocumentation;
use AliAslani\Apilex\Console\Commands\ClearDocumentationCache;
use AliAslani\Apilex\Console\Commands\ExportDocumentation;
use AliAslani\Apilex\DocumentTransformers\AddDocumentTags;
use AliAslani\Apilex\DocumentTransformers\CleanupUnusedResponseReferencesTransformer;
use AliAslani\Apilex\Extensions\ExceptionToResponseExtension;
use AliAslani\Apilex\Extensions\OperationExtension;
use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Http\Controllers\LoginController;
use AliAslani\Apilex\Http\Middleware\RestrictedDocsAccess;
use AliAslani\Apilex\Infer\Definition\FunctionLikeDefinition;
use AliAslani\Apilex\Infer\Extensions\ExtensionsBroker;
use AliAslani\Apilex\Infer\Extensions\IndexBuildingBroker;
use AliAslani\Apilex\Infer\Extensions\InferExtension;
use AliAslani\Apilex\Infer\Scope\Index;
use AliAslani\Apilex\Infer\Scope\LazyShallowReflectionIndex;
use AliAslani\Apilex\Infer\Services\FileParser;
use AliAslani\Apilex\Support\ExceptionToResponseExtensions\AuthenticationExceptionToResponseExtension;
use AliAslani\Apilex\Support\ExceptionToResponseExtensions\AuthorizationExceptionToResponseExtension;
use AliAslani\Apilex\Support\ExceptionToResponseExtensions\HttpExceptionToResponseExtension;
use AliAslani\Apilex\Support\ExceptionToResponseExtensions\NotFoundExceptionToResponseExtension;
use AliAslani\Apilex\Support\ExceptionToResponseExtensions\ValidationExceptionToResponseExtension;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\IndexBuilders\IndexBuilder;
use AliAslani\Apilex\Support\IndexBuilders\PaginatorsCandidatesBuilder;
use AliAslani\Apilex\Support\InferExtensions\AbortHelpersExceptionInfer;
use AliAslani\Apilex\Support\InferExtensions\AfterAnonymousResourceCollectionDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterCursorPaginatorDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterEloquentCollectionDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterJsonApiResourceDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterJsonResourceDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterLengthAwarePaginatorDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterPaginatorDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterResourceCollectionDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\AfterResponseDefinitionCreatedExtension;
use AliAslani\Apilex\Support\InferExtensions\ArrayMergeReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\ArrStaticMethodReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\EloquentBuilderExtension;
use AliAslani\Apilex\Support\InferExtensions\FacadeStaticMethodReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\JsonApiResourceCollectionMethodReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\JsonApiResourceMethodReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\JsonResourceExtension;
use AliAslani\Apilex\Support\InferExtensions\JsonResponseMethodReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\ModelExtension;
use AliAslani\Apilex\Support\InferExtensions\PaginateMethodsReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\PossibleExceptionInfer;
use AliAslani\Apilex\Support\InferExtensions\RequestExtension;
use AliAslani\Apilex\Support\InferExtensions\ResourceCollectionTypeInfer;
use AliAslani\Apilex\Support\InferExtensions\ResourceResponseMethodReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\ResponseFactoryTypeInfer;
use AliAslani\Apilex\Support\InferExtensions\ShallowFunctionDefinition;
use AliAslani\Apilex\Support\InferExtensions\TransformsToResourceCollectionExtension;
use AliAslani\Apilex\Support\InferExtensions\TranslationReturnTypeExtension;
use AliAslani\Apilex\Support\InferExtensions\TypeTraceInfer;
use AliAslani\Apilex\Support\InferExtensions\ValidatorTypeInfer;
use AliAslani\Apilex\Support\Type\FunctionType;
use AliAslani\Apilex\Support\Type\TemplateType;
use AliAslani\Apilex\Support\Type\VoidType;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\ArrayableToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\BinaryFileResponseToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\CarbonInterfaceToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\CollectionToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\CursorPaginatorTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\EloquentCollectionToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\EnumToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\JsonApiAnonymousCollectionTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\JsonApiPaginatedResourceResponseToSchemaExtension;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\JsonApiResourceResponseToSchemaExtension;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\JsonApiResourceTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\JsonResourceTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\LengthAwarePaginatorTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\PaginatedResourceResponseTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\PaginatorTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\PlainObjectToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\ResourceCollectionTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\ResourceResponseTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\ResponsableTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\ResponseTypeToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\StreamedResponseToSchema;
use AliAslani\Apilex\Support\TypeToSchemaExtensions\VoidTypeToSchema;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Routing\Router;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ApilexServiceProvider extends PackageServiceProvider
{
    public $singletons = [
        PrettyPrinter::class => PrettyPrinter\Standard::class,
        GeneratorConfigCollection::class => GeneratorConfigCollection::class,
        CacheableGenerator::class => CacheableGenerator::class,
    ];

    public function configurePackage(Package $package): void
    {
        $package
            ->name('api-docs')
            ->hasConfigFile()
            ->hasCommand(ExportDocumentation::class)
            ->hasCommand(AnalyzeDocumentation::class)
            ->hasCommand(CacheDocumentation::class)
            ->hasCommand(ClearDocumentationCache::class)
            ->hasViews('api-docs');

        $this->app->singleton(FileParser::class, function () {
            return new FileParser(
                (new ParserFactory)->createForHostVersion()
            );
        });

        $this->app->singleton(LazyShallowReflectionIndex::class, function () {
            return new LazyShallowReflectionIndex(
                // Abort helpers are handled in the extension and these definitions are needed to avoid leaking the
                // annotated exceptions to the caller's definitions.
                functions: [
                    'abort' => $abortType = new FunctionLikeDefinition(type: new FunctionType('abort', returnType: new VoidType)),
                    'abort_if' => $abortType,
                    'abort_unless' => $abortType,
                    'throw_if' => $throwType = new FunctionLikeDefinition(type: new FunctionType('throw_if', returnType: new VoidType)),
                    'throw_unless' => $throwType,
                ]
            );
        });

        $this->app->singleton(Index::class, function () {
            $index = new Index;
            foreach ((require __DIR__.'/../dictionaries/classMap.php') ?: [] as $className => $serializedClassDefinition) {
                $index->classesDefinitions[$className] = unserialize($serializedClassDefinition);
            }

            $templates = [$tValue = new TemplateType('TValue')];
            $index->functionsDefinitions['tap'] = new ShallowFunctionDefinition(
                type: tap(new FunctionType(
                    name: 'tap',
                    arguments: [
                        'value' => $tValue,
                    ],
                    returnType: $tValue,
                ), function (FunctionType $type) use ($templates) {
                    $type->templates = $templates;
                })
            );

            return $index;
        });

        $this->app->singleton(Infer::class);

        $this->app->when(ExtensionsBroker::class)
            ->needs('$extensions')
            ->give(function ($app) {
                $extensions = array_merge(config('api-docs.extensions', []), Apilex::$extensions);

                $inferExtensionsClasses = array_values(array_filter(
                    $extensions,
                    fn ($e) => is_a($e, InferExtension::class, true),
                ));

                $inferExtensionsClasses = array_merge($inferExtensionsClasses, [
                    JsonApiResourceMethodReturnTypeExtension::class,
                    JsonApiResourceCollectionMethodReturnTypeExtension::class,
                    AfterJsonApiResourceDefinitionCreatedExtension::class,
                    AfterEloquentCollectionDefinitionCreatedExtension::class,
                    JsonResourceExtension::class,
                    ResourceResponseMethodReturnTypeExtension::class,
                    JsonResponseMethodReturnTypeExtension::class,
                    ModelExtension::class,
                    TransformsToResourceCollectionExtension::class,
                    EloquentBuilderExtension::class,
                    RequestExtension::class,
                    AfterJsonResourceDefinitionCreatedExtension::class,
                    AfterLengthAwarePaginatorDefinitionCreatedExtension::class,
                    AfterPaginatorDefinitionCreatedExtension::class,
                    AfterCursorPaginatorDefinitionCreatedExtension::class,
                    AfterResourceCollectionDefinitionCreatedExtension::class,
                    AfterAnonymousResourceCollectionDefinitionCreatedExtension::class,
                    AfterResponseDefinitionCreatedExtension::class,
                ]);

                return array_merge(
                    [
                        new PossibleExceptionInfer,
                        new AbortHelpersExceptionInfer,

                        new PaginateMethodsReturnTypeExtension,
                        new FacadeStaticMethodReturnTypeExtension,
                        new ArrStaticMethodReturnTypeExtension,

                        new ValidatorTypeInfer,
                        new ResourceCollectionTypeInfer,
                        new ResponseFactoryTypeInfer,

                        new ArrayMergeReturnTypeExtension,
                        $app->make(TranslationReturnTypeExtension::class),

                        /* Keep this extension last, so the trace info is preserved. */
                        new TypeTraceInfer,
                    ],
                    array_map(function ($class) {
                        return app($class);
                    }, $inferExtensionsClasses)
                );
            });

        $this->app->when(IndexBuildingBroker::class)
            ->needs('$indexBuilders')
            ->give(function () {
                $extensions = array_merge(config('api-docs.extensions', []), Apilex::$extensions);

                $indexBuilders = array_values(array_filter(
                    $extensions,
                    fn ($e) => is_a($e, IndexBuilder::class, true),
                ));

                return array_map(function ($class) {
                    return app($class);
                }, array_merge([PaginatorsCandidatesBuilder::class], $indexBuilders));
            });

        $this->app->bind(TypeTransformer::class, function (Application $application, array $parameters) {
            $extensions = array_merge(config('api-docs.extensions', []), Apilex::$extensions);

            $typesToSchemaExtensions = array_values(array_filter(
                $extensions,
                fn ($e) => is_a($e, TypeToSchemaExtension::class, true),
            ));

            $exceptionToResponseExtensions = array_values(array_filter(
                $extensions,
                fn ($e) => is_a($e, ExceptionToResponseExtension::class, true),
            ));

            return new TypeTransformer(
                $parameters['infer'] ?? $application->make(Infer::class),
                $parameters['context'],
                typeToSchemaExtensionsClasses: $parameters['typeToSchemaExtensions'] ?? array_merge([
                    PlainObjectToSchema::class,
                    ResponsableTypeToSchema::class,
                    ArrayableToSchema::class,
                    EnumToSchema::class,
                    JsonResourceTypeToSchema::class,
                    JsonApiResourceTypeToSchema::class,
                    CollectionToSchema::class,
                    EloquentCollectionToSchema::class,
                    ResourceCollectionTypeToSchema::class,
                    CursorPaginatorTypeToSchema::class,
                    PaginatorTypeToSchema::class,
                    LengthAwarePaginatorTypeToSchema::class,
                    ResponseTypeToSchema::class,
                    BinaryFileResponseToSchema::class,
                    StreamedResponseToSchema::class,
                    ResourceResponseTypeToSchema::class,
                    PaginatedResourceResponseTypeToSchema::class,
                    JsonApiAnonymousCollectionTypeToSchema::class,
                    JsonApiResourceResponseToSchemaExtension::class,
                    JsonApiPaginatedResourceResponseToSchemaExtension::class,
                    CarbonInterfaceToSchema::class,
                    VoidTypeToSchema::class,
                ], $typesToSchemaExtensions),
                exceptionToResponseExtensionsClasses: $parameters['exceptionToResponseExtensions'] ?? array_merge([
                    ValidationExceptionToResponseExtension::class,
                    AuthorizationExceptionToResponseExtension::class,
                    AuthenticationExceptionToResponseExtension::class,
                    HttpExceptionToResponseExtension::class,
                    NotFoundExceptionToResponseExtension::class,
                ], $exceptionToResponseExtensions),
            );
        });
    }

    public function bootingPackage()
    {
        Apilex::configure()
            ->useConfig(config('api-docs'))
            ->withOperationTransformers(function (OperationTransformers $transformers) {
                $extensions = array_merge(config('api-docs.extensions', []), Apilex::$extensions);

                $operationExtensions = array_values(array_filter(
                    $extensions,
                    fn ($e) => is_a($e, OperationExtension::class, true),
                ));

                $transformers->append($operationExtensions);
            })
            ->withDocumentTransformers([
                AddDocumentTags::class,
                CleanupUnusedResponseReferencesTransformer::class,
            ]);

        if (Apilex::$defaultRoutesIgnored) {
            Apilex::configure()->expose(false);
        }

        $this->app->booted(function () {
            $this->registerRoutes();
        });
    }

    private function registerRoutes(): void
    {
        /** @var Router $router */
        $router = $this->app->get(Router::class);

        if (! Apilex::$defaultRoutesIgnored && ! $this->app->routesAreCached()) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }

        $router->get('docs/login', [LoginController::class, 'showLoginForm'])
            ->middleware(['web'])
            ->name('api-docs.login');

        $router->post('docs/login', [LoginController::class, 'login'])
            ->middleware(['web', 'throttle:'.config()->integer('api-docs.auth.max_attempts', 5).',1'])
            ->name('api-docs.login.submit');

        $router->post('docs/logout', [LoginController::class, 'logout'])
            ->middleware(['web'])
            ->name('api-docs.logout');

        foreach (Apilex::getConfigurationsInstance()->all() as $api => $generatorConfig) {
            if ($generatorConfig->uiRoute) {
                $cb = is_callable($generatorConfig->uiRoute)
                    ? $generatorConfig->uiRoute
                    : fn ($router, $action) => $router->get($generatorConfig->uiRoute, $action);

                $cb($router, function (CacheableGenerator $generator) use ($api) {
                    $config = Apilex::getGeneratorConfig($api);

                    return view($config->renderer()->view, [
                        'spec' => $generator($config),
                        'config' => $config,
                    ]);
                })->middleware($generatorConfig->get('middleware', [RestrictedDocsAccess::class]));
            }

            if ($generatorConfig->documentRoute) {
                $cb = is_callable($generatorConfig->documentRoute)
                    ? $generatorConfig->documentRoute
                    : fn ($router, $action) => $router->get($generatorConfig->documentRoute, $action);

                $cb($router, function (CacheableGenerator $generator) use ($api) {
                    $config = Apilex::getGeneratorConfig($api);

                    return response()->json($generator($config), options: JSON_PRETTY_PRINT);
                })->middleware($generatorConfig->get('middleware', [RestrictedDocsAccess::class]));
            }
        }
    }
}
