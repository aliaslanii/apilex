<?php

namespace AliAslani\Apilex\Infer\SimpleTypeGetters;

use AliAslani\Apilex\Support\Type\Literal\LiteralBooleanType;
use AliAslani\Apilex\Support\Type\NullType;
use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\UnknownType;
use PhpParser\Node;

class ConstFetchTypeGetter
{
    public function __invoke(Node\Expr\ConstFetch $node): Type
    {
        if ($node->name->toString() === 'null') {
            return new NullType;
        }

        if ($node->name->toString() === 'true') {
            return new LiteralBooleanType(true);
        }

        if ($node->name->toString() === 'false') {
            return new LiteralBooleanType(false);
        }

        return new UnknownType('Cannot get type from constant fetch');
    }
}
