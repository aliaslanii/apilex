<?php

namespace AliAslani\Scramble\Console\Commands;

use AliAslani\Scramble\Console\Commands\Concerns\ManagesDocumentationCache;
use AliAslani\Scramble\Generator;
use AliAslani\Scramble\Scramble;
use Illuminate\Console\Command;

class CacheDocumentation extends Command
{
    use ManagesDocumentationCache;

    protected $signature = 'scramble:cache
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
            $config = Scramble::getGeneratorConfig($api);

            cache()->store($store)->forever(
                $this->cacheKey($api),
                $generator($config),
            );

            $this->info("OpenAPI document cached for [{$api}] API.");
        }

        return self::SUCCESS;
    }
}
