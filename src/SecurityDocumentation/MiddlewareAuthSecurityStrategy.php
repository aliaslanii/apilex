<?php

namespace AliAslani\Apilex\SecurityDocumentation;

use AliAslani\Apilex\Configuration\OperationTransformers;
use AliAslani\Apilex\Configuration\SecurityDocumentationContext;
use AliAslani\Apilex\Contracts\SecurityDocumentationStrategy;
use AliAslani\Apilex\GeneratorConfig;
use AliAslani\Apilex\Support\Generator\OpenApi;
use AliAslani\Apilex\Support\Generator\Operation;
use AliAslani\Apilex\Support\Generator\SecurityScheme;
use AliAslani\Apilex\Support\RouteInfo;
use Illuminate\Routing\Route;
use Illuminate\Support\Str;

class MiddlewareAuthSecurityStrategy implements SecurityDocumentationStrategy
{
    private SecurityScheme $scheme;

    /**
     * @param  list<string>  $middleware
     */
    public function __construct(
        private array $middleware = ['auth', 'auth:*'],
        ?SecurityScheme $scheme = null,
    ) {
        $this->scheme = $scheme ?? SecurityScheme::http('bearer');
    }

    public function configure(SecurityDocumentationContext $context): GeneratorConfig
    {
        $hasAuthenticatedRoutes = $context->routes->contains(
            fn (Route $route) => $this->routeHasMiddleware($route),
        );

        if (! $hasAuthenticatedRoutes) {
            return $context->config;
        }

        return $context->config
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure($this->scheme);
            })
            ->withOperationTransformers(function (OperationTransformers $transformers) {
                $transformers->prepend(function (Operation $operation, RouteInfo $routeInfo): void {
                    if ($this->routeHasMiddleware($routeInfo->route)) {
                        return;
                    }

                    $operation->security = [];
                });
            });
    }

    private function routeHasMiddleware(Route $route): bool
    {
        return collect($route->gatherMiddleware())
            ->some(fn (string $middleware) => Str::is($this->middleware, $middleware));
    }
}
