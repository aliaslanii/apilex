<?php

namespace AliAslani\Scramble;

use AliAslani\Scramble\Configuration\GeneratorConfigCollection;
use AliAslani\Scramble\Configuration\OperationTransformers;
use AliAslani\Scramble\Console\Commands\AnalyzeDocumentation;
use AliAslani\Scramble\Console\Commands\CacheDocumentation;
use AliAslani\Scramble\Console\Commands\ClearDocumentationCache;
use AliAslani\Scramble\Console\Commands\ExportDocumentation;
use AliAslani\Scramble\DocumentTransformers\AddDocumentTags;
use AliAslani\Scramble\DocumentTransformers\CleanupUnusedResponseReferencesTransformer;
use AliAslani\Scramble\Extensions\ExceptionToResponseExtension;
use AliAslani\Scramble\Extensions\OperationExtension;
use AliAslani\Scramble\Extensions\TypeToSchemaExtension;
use AliAslani\Scramble\Http\Controllers\LoginController;
use AliAslani\Scramble\Http\Middleware\RestrictedDocsAccess;
use AliAslani\Scramble\Infer\Definition\FunctionLikeDefinition;
use AliAslani\Scramble\Infer\Extensions\ExtensionsBroker;
use AliAslani\Scramble\Infer\Extensions\IndexBuildingBroker;
use AliAslani\Scramble\Infer\Extensions\InferExtension;
use AliAslani\Scramble\Infer\Scope\Index;
use AliAslani\Scramble\Infer\Scope\LazyShallowReflectionIndex;
use AliAslani\Scramble\Infer\Services\FileParser;
use AliAslani\Scramble\Support\ExceptionToResponseExtensions\AuthenticationExceptionToResponseExtension;
use AliAslani\Scramble\Support\ExceptionToResponseExtensions\AuthorizationExceptionToResponseExtension;
use AliAslani\Scramble\Support\ExceptionToResponseExtensions\HttpExceptionToResponseExtension;
use AliAslani\Scramble\Support\ExceptionToResponseExtensions\NotFoundExceptionToResponseExtension;
use AliAslani\Scramble\Support\ExceptionToResponseExtensions\ValidationExceptionToResponseExtension;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\IndexBuilders\IndexBuilder;
use AliAslani\Scramble\Support\IndexBuilders\PaginatorsCandidatesBuilder;
use AliAslani\Scramble\Support\InferExtensions\AbortHelpersExceptionInfer;
use AliAslani\Scramble\Support\InferExtensions\AfterAnonymousResourceCollectionDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterCursorPaginatorDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterEloquentCollectionDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterJsonApiResourceDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterJsonResourceDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterLengthAwarePaginatorDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterPaginatorDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterResourceCollectionDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\AfterResponseDefinitionCreatedExtension;
use AliAslani\Scramble\Support\InferExtensions\ArrayMergeReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\ArrStaticMethodReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\EloquentBuilderExtension;
use AliAslani\Scramble\Support\InferExtensions\FacadeStaticMethodReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\JsonApiResourceCollectionMethodReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\JsonApiResourceMethodReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\JsonResourceExtension;
use AliAslani\Scramble\Support\InferExtensions\JsonResponseMethodReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\ModelExtension;
use AliAslani\Scramble\Support\InferExtensions\PaginateMethodsReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\PossibleExceptionInfer;
use AliAslani\Scramble\Support\InferExtensions\RequestExtension;
use AliAslani\Scramble\Support\InferExtensions\ResourceCollectionTypeInfer;
use AliAslani\Scramble\Support\InferExtensions\ResourceResponseMethodReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\ResponseFactoryTypeInfer;
use AliAslani\Scramble\Support\InferExtensions\ShallowFunctionDefinition;
use AliAslani\Scramble\Support\InferExtensions\TransformsToResourceCollectionExtension;
use AliAslani\Scramble\Support\InferExtensions\TranslationReturnTypeExtension;
use AliAslani\Scramble\Support\InferExtensions\TypeTraceInfer;
use AliAslani\Scramble\Support\InferExtensions\ValidatorTypeInfer;
use AliAslani\Scramble\Support\Type\FunctionType;
use AliAslani\Scramble\Support\Type\TemplateType;
use AliAslani\Scramble\Support\Type\VoidType;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\ArrayableToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\BinaryFileResponseToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\CarbonInterfaceToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\CollectionToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\CursorPaginatorTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\EloquentCollectionToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\EnumToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\JsonApiAnonymousCollectionTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\JsonApiPaginatedResourceResponseToSchemaExtension;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\JsonApiResourceResponseToSchemaExtension;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\JsonApiResourceTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\JsonResourceTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\LengthAwarePaginatorTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\PaginatedResourceResponseTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\PaginatorTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\PlainObjectToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\ResourceCollectionTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\ResourceResponseTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\ResponsableTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\ResponseTypeToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\StreamedResponseToSchema;
use AliAslani\Scramble\Support\TypeToSchemaExtensions\VoidTypeToSchema;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Routing\Router;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ScrambleServiceProvider extends PackageServiceProvider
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
                $extensions = array_merge(config('api-docs.extensions', []), Scramble::$extensions);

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
                $extensions = array_merge(config('api-docs.extensions', []), Scramble::$extensions);

                $indexBuilders = array_values(array_filter(
                    $extensions,
                    fn ($e) => is_a($e, IndexBuilder::class, true),
                ));

                return array_map(function ($class) {
                    return app($class);
                }, array_merge([PaginatorsCandidatesBuilder::class], $indexBuilders));
            });

        $this->app->bind(TypeTransformer::class, function (Application $application, array $parameters) {
            $extensions = array_merge(config('api-docs.extensions', []), Scramble::$extensions);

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
        Scramble::configure()
            ->useConfig(config('api-docs'))
            ->withOperationTransformers(function (OperationTransformers $transformers) {
                $extensions = array_merge(config('api-docs.extensions', []), Scramble::$extensions);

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

        if (Scramble::$defaultRoutesIgnored) {
            Scramble::configure()->expose(false);
        }

        $this->app->booted(function () {
            $this->registerRoutes();
        });
    }

    private function registerRoutes(): void
    {
        /** @var Router $router */
        $router = $this->app->get(Router::class);

        $router->get('docs/login', [LoginController::class, 'showLoginForm'])
            ->middleware(['web'])
            ->name('api-docs.login');

        $router->post('docs/login', [LoginController::class, 'login'])
            ->middleware(['web'])
            ->name('api-docs.login.submit');

        $router->post('docs/logout', [LoginController::class, 'logout'])
            ->middleware(['web'])
            ->name('api-docs.logout');

        foreach (Scramble::getConfigurationsInstance()->all() as $api => $generatorConfig) {
            if ($generatorConfig->uiRoute) {
                $cb = is_callable($generatorConfig->uiRoute)
                    ? $generatorConfig->uiRoute
                    : fn ($router, $action) => $router->get($generatorConfig->uiRoute, $action);

                $cb($router, function (CacheableGenerator $generator) use ($api) {
                    $config = Scramble::getGeneratorConfig($api);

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
                    $config = Scramble::getGeneratorConfig($api);

                    return response()->json($generator($config), options: JSON_PRETTY_PRINT);
                })->middleware($generatorConfig->get('middleware', [RestrictedDocsAccess::class]));
            }
        }
    }
}
