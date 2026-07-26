<?php

namespace AliAslani\Scramble\Infer\Handler;

use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Support\Type\KeyedArrayType;
use AliAslani\Scramble\Support\Type\TypeHelper;
use PhpParser\Node;

class ArrayHandler
{
    public function shouldHandle($node)
    {
        return $node instanceof Node\Expr\Array_;
    }

    public function leave(Node\Expr\Array_ $node, Scope $scope)
    {
        $arrayItems = collect($node->items)
            ->filter()
            ->map(fn (Node\Expr\ArrayItem $arrayItem) => $scope->getType($arrayItem))
            ->all();

        $scope->setType(
            $node,
            TypeHelper::unpackIfArray(new KeyedArrayType($arrayItems))
        );
    }
}
