<?php

namespace AliAslani\Scramble\Infer;

use AliAslani\Scramble\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Infer\Services\ReferenceTypeResolver;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\UnknownType;

class AutoResolvingArgumentTypeBag implements ArgumentTypeBag
{
    /**
     * @param  array<array-key, Type>  $arguments
     */
    public function __construct(private Scope $scope, private array $arguments) {}

    public function get(string $name, int $position, ?Type $default = new UnknownType): ?Type
    {
        if ($argumentType = $this->arguments[$name] ?? $this->arguments[$position] ?? null) {
            return ReferenceTypeResolver::getInstance()->resolve($this->scope, $argumentType);
        }

        return $default;
    }

    public function map(callable $cb): ArgumentTypeBag
    {
        return new self(
            $this->scope,
            collect($this->arguments)->map(fn ($t, $key) => $cb($t, $key))->all(),
        );
    }

    public function all(): array
    {
        return array_map(
            fn ($t) => ReferenceTypeResolver::getInstance()->resolve($this->scope, $t),
            $this->arguments,
        );
    }

    public function count(): int
    {
        return count($this->arguments);
    }

    /** @return array<array-key, Type> */
    public function allUnresolved(): array
    {
        return $this->arguments;
    }
}
