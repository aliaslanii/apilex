<?php

namespace AliAslani\Scramble\Infer\SimpleTypeGetters;

use AliAslani\Scramble\Support\Type\Literal\LiteralFloatType;
use AliAslani\Scramble\Support\Type\Literal\LiteralIntegerType;
use AliAslani\Scramble\Support\Type\Literal\LiteralStringType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\UnknownType;
use PhpParser\Node;

class ScalarTypeGetter
{
    public function __invoke(Node\Scalar $node): Type
    {
        if ($node instanceof Node\Scalar\String_) {
            return new LiteralStringType($node->value);
        }

        if ($node instanceof Node\Scalar\LNumber) {
            return new LiteralIntegerType($node->value);
        }

        if ($node instanceof Node\Scalar\DNumber) {
            return new LiteralFloatType($node->value);
        }

        return new UnknownType('Cannot get type from scalar');
    }
}
