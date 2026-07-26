<?php

namespace AliAslani\Scramble\Console\Commands\Concerns;

use AliAslani\Scramble\Scramble;

trait ManagesDocumentationCache
{
    protected function ensureDocumentationCacheConfigured(): bool
    {
        if (! is_string(config('api-docs.cache.store'))) {
            $this->info('Documentation cache store is not configured. Set `api-docs.cache.store` in your config.');

            return false;
        }

        if (! is_string(config('api-docs.cache.key'))) {
            $this->info('Documentation cache key is not configured. Set `api-docs.cache.key` in your config.');

            return false;
        }

        return true;
    }

    /** @return string[] */
    protected function resolveApis(): array
    {
        $apis = array_filter((array) ($this->option('api') ?: []));

        if ($apis === [] || $apis === ['*']) {
            return array_keys(Scramble::getConfigurationsInstance()->all());
        }

        return $apis;
    }

    protected function cacheKey(string $api): string
    {
        $key = config('api-docs.cache.key');

        return (is_string($key) ? $key : '').':'.$api;
    }
}
