<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Scope\Scope;
use AliAslani\Apilex\Support\Type\Type;
use PhpParser\Node\Expr;

interface ExpressionTypeInferExtension extends InferExtension
{
    public function getType(Expr $node, Scope $scope): ?Type;
}
