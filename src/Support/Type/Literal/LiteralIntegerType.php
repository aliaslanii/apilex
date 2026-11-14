<?php

namespace AliAslani\Apilex\Support\Type\Literal;

use AliAslani\Apilex\Support\Type\Contracts\LiteralType;
use AliAslani\Apilex\Support\Type\IntegerType;
use AliAslani\Apilex\Support\Type\Type;

class LiteralIntegerType extends IntegerType implements LiteralType
{
    public int $value;

    public function __construct(int $value)
    {
        $this->value = $value;
    }

    public function getValue(): int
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
