<?php

namespace AliAslani\Apilex\Configuration;

use AliAslani\Apilex\Apilex;
use AliAslani\Apilex\GeneratorConfig;
use Illuminate\Routing\Router;
use LogicException;

class GeneratorConfigCollection
{
    /**
     * @var array<string, GeneratorConfig>
     */
    private array $apis = [];

    public function __construct()
    {
        $this->apis[Apilex::DEFAULT_API] = $this->buildDefaultApiConfiguration();
    }

    private function buildDefaultApiConfiguration(): GeneratorConfig
    {
        return (new GeneratorConfig(name: Apilex::DEFAULT_API))
            ->expose(
                ui: fn (Router $router, $action) => $router->get('docs/api', $action)->name('apilex.docs.ui'),
                document: fn (Router $router, $action) => $router->get('docs/api.json', $action)->name('apilex.docs.document'),
            );
    }

    public function get(string $name): GeneratorConfig
    {
        if (! array_key_exists($name, $this->apis)) {
            throw new LogicException("$name API is not registered. Register the API using `Apilex::registerApi` first.");
        }

        return $this->apis[$name];
    }

    public function register(string $name, array $config): GeneratorConfig
    {
        $this->apis[$name] = $generatorConfig = $this->apis[Apilex::DEFAULT_API]
            ->cloneWithoutExposing($name)
            ->useConfig(array_merge(config('api-docs') ?: [], $config));

        return $generatorConfig;
    }

    public function all(): array
    {
        return $this->apis;
    }
}
