<?php

namespace AliAslani\Scramble\Support\Type\Contracts;

interface LiteralString extends LiteralType
{
    public function getValue(): string;
}
