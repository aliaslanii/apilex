<?php

namespace AliAslani\Apilex\Support\Type\Contracts;

interface LiteralString extends LiteralType
{
    public function getValue(): string;
}
