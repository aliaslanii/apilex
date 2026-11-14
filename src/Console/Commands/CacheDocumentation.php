<?php

namespace AliAslani\Apilex\Console\Commands;

use AliAslani\Apilex\Apilex;
use AliAslani\Apilex\Console\Commands\Concerns\ManagesDocumentationCache;
use AliAslani\Apilex\Generator;
use Illuminate\Console\Command;

class CacheDocumentation extends Command
{
    use ManagesDocumentationCache;

    protected $signature = 'apilex:cache
        {--api=* : The API to cache a documentation for (by default, caches all APIs)}
    ';

    protected $description = 'Cache the generated OpenAPI document.';

    public function handle(Generator $generator): int
    {
        if (! $this->ensureDocumentationCacheConfigured()) {
            return self::SUCCESS;
        }

        $store = config('api-docs.cache.store');
        if (! is_string($store)) {
            return self::SUCCESS;
        }

        foreach ($this->resolveApis() as $api) {
            $config = Apilex::getGeneratorConfig($api);

            cache()->store($store)->forever(
                $this->cacheKey($api),
                $generator($config),
            );

            $this->info("OpenAPI document cached for [{$api}] API.");
        }

        return self::SUCCESS;
    }
}
