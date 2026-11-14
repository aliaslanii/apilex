<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Scope\Scope;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\ObjectType;
use PhpParser\Node\Expr;

/**
 * I know, this name cannot be pronounced from the first try.
 */
interface ExpressionExceptionExtension extends InferExtension
{
    /**
     * @return array<ObjectType|Generic> Possible extensions returned from an expression.
     */
    public function getException(Expr $node, Scope $scope): array;
}
