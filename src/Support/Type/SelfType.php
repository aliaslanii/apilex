<?php

namespace AliAslani\Apilex\Support\Type;

class SelfType extends ObjectType
{
    public function isSame(Type $type)
    {
        return false;
    }

    public function toString(): string
    {
        return 'self';
    }
}
