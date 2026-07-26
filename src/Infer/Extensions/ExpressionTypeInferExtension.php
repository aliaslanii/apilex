<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Support\Type\Type;
use PhpParser\Node\Expr;

interface ExpressionTypeInferExtension extends InferExtension
{
    public function getType(Expr $node, Scope $scope): ?Type;
}
