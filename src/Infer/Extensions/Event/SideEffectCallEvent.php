<?php

namespace AliAslani\Apilex\Infer\Extensions\Event;

use AliAslani\Apilex\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Apilex\Infer\Definition\FunctionLikeDefinition;
use AliAslani\Apilex\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Apilex\Infer\Scope\Scope;
use PhpParser\Node\Expr\CallLike;

class SideEffectCallEvent
{
    use ArgumentTypesAware;

    public function __construct(
        public readonly FunctionLikeDefinition $definition,
        public readonly FunctionLikeDefinition $calledDefinition,
        public readonly CallLike $node,
        public readonly Scope $scope,
        public readonly ArgumentTypeBag $arguments,
    ) {}
}
