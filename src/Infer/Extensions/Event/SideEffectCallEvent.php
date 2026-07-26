<?php

namespace AliAslani\Scramble\Infer\Extensions\Event;

use AliAslani\Scramble\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Scramble\Infer\Definition\FunctionLikeDefinition;
use AliAslani\Scramble\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Scramble\Infer\Scope\Scope;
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
