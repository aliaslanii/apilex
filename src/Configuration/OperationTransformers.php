<?php

namespace AliAslani\Scramble\Configuration;

use AliAslani\Scramble\Contracts\OperationTransformer;
use AliAslani\Scramble\Support\OperationExtensions\DeprecationExtension;
use AliAslani\Scramble\Support\OperationExtensions\ErrorResponsesExtension;
use AliAslani\Scramble\Support\OperationExtensions\RequestBodyExtension;
use AliAslani\Scramble\Support\OperationExtensions\RequestEssentialsExtension;
use AliAslani\Scramble\Support\OperationExtensions\ResponseExtension;
use AliAslani\Scramble\Support\OperationExtensions\ResponseHeadersExtension;
use Illuminate\Support\Arr;

class OperationTransformers
{
    protected array $transformers = [];

    protected array $appends = [];

    protected array $prepends = [];

    public function append(array|callable|string $transformers)
    {
        $this->appends = array_merge(
            $this->appends,
            Arr::wrap($transformers)
        );

        return $this;
    }

    public function prepend(array|callable|string $transformers)
    {
        $this->prepends = array_merge(
            $this->prepends,
            Arr::wrap($transformers)
        );

        return $this;
    }

    public function use(array $transformers)
    {
        $this->transformers = $transformers;

        return $this;
    }

    /**
     * @return list<callable|class-string<OperationTransformer>>
     */
    public function all(): array
    {
        $base = $this->transformers ?: [
            RequestEssentialsExtension::class,
            RequestBodyExtension::class,
            ErrorResponsesExtension::class,
            ResponseExtension::class,
            ResponseHeadersExtension::class,
            DeprecationExtension::class,
        ];

        return array_values(array_unique([
            ...$this->prepends,
            ...$base,
            ...$this->appends,
        ], SORT_REGULAR));
    }
}
