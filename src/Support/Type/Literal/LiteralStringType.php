<?php

namespace AliAslani\Apilex\Support\Type\Literal;

use AliAslani\Apilex\Support\Type\Contracts\LiteralString;
use AliAslani\Apilex\Support\Type\StringType;
use AliAslani\Apilex\Support\Type\Type;

class LiteralStringType extends StringType implements LiteralString
{
    public string $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public function getValue(): string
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
