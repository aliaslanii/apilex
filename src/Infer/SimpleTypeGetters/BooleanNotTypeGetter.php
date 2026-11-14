<?php

namespace AliAslani\Apilex\Infer\SimpleTypeGetters;

use AliAslani\Apilex\Support\Type\BooleanType;
use AliAslani\Apilex\Support\Type\Type;
use PhpParser\Node;

class BooleanNotTypeGetter
{
    public function __invoke(Node\Expr\BooleanNot $node): Type
    {
        return new BooleanType;
    }
}
