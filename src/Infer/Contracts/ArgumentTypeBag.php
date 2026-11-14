<?php

namespace AliAslani\Apilex\Infer\Contracts;

use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\UnknownType;
use Countable;

interface ArgumentTypeBag extends Countable
{
    public function get(string $name, int $position, ?Type $default = new UnknownType): ?Type;

    /** @return array<array-key, Type> */
    public function all(): array;

    /**
     * @param  callable(Type, string|int): Type  $cb
     */
    public function map(callable $cb): self;
}
