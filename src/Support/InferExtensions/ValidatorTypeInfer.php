<?php

namespace AliAslani\Apilex\Support\InferExtensions;

use AliAslani\Apilex\Infer\Extensions\ExpressionTypeInferExtension;
use AliAslani\Apilex\Infer\Scope\Scope;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\TypeHelper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use PhpParser\Node;
use PhpParser\Node\Expr;

class ValidatorTypeInfer implements ExpressionTypeInferExtension
{
    public function getType(Expr $node, Scope $scope): ?Type
    {
        // Validator::make
        if (
            $node instanceof Node\Expr\StaticCall
            && ($node->class instanceof Node\Name && is_a($node->class->toString(), ValidatorFacade::class, true))
        ) {
            return new Generic(Validator::class, [
                TypeHelper::getArgType($scope, $node->args, ['rules', 1]),
            ]);
        }

        return null;
    }
}
