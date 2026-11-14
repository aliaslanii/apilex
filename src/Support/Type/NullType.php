<?php

namespace AliAslani\Apilex\Support\Type;

class NullType extends AbstractType
{
    public function isSame(Type $type)
    {
        return $type instanceof static;
    }

    public function toString(): string
    {
        return 'null';
    }
}
