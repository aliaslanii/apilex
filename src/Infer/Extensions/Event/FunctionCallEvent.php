<?php

namespace AliAslani\Scramble\Infer\Extensions\Event;

use AliAslani\Scramble\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Scramble\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Scramble\Infer\Scope\Scope;

class FunctionCallEvent
{
    use ArgumentTypesAware;

    public function __construct(
        public readonly string $name,
        public readonly Scope $scope,
        public readonly ArgumentTypeBag $arguments,
    ) {}

    public function getDefinition()
    {
        return $this->scope->index->getFunctionDefinition($this->name);
    }

    public function getName()
    {
        return $this->name;
    }
}
