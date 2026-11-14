<?php

namespace AliAslani\Apilex\Support\Type\Contracts;

use AliAslani\Apilex\Support\Type\Type;

/**
 * This is the type which resolution is posponed until the internal template type is known.
 */
interface LateResolvingType extends Type
{
    public function resolve(): Type;

    public function isResolvable(): bool;
}
