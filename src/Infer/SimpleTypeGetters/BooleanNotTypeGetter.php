<?php

namespace AliAslani\Scramble\Infer\SimpleTypeGetters;

use AliAslani\Scramble\Support\Type\BooleanType;
use AliAslani\Scramble\Support\Type\Type;
use PhpParser\Node;

class BooleanNotTypeGetter
{
    public function __invoke(Node\Expr\BooleanNot $node): Type
    {
        return new BooleanType;
    }
}
