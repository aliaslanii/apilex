<?php

namespace AliAslani\Apilex\Support\Type\Literal;

use AliAslani\Apilex\Support\Type\Contracts\LiteralType;
use AliAslani\Apilex\Support\Type\FloatType;
use AliAslani\Apilex\Support\Type\Type;

class LiteralFloatType extends FloatType implements LiteralType
{
    public float $value;

    public function __construct(float $value)
    {
        $this->value = $value;
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function isSame(Type $type)
    {
        return $type instanceof static && $type->value === $this->value;
    }

    public function toString(): string
    {
        return parent::toString()."($this->value)";
    }
}
