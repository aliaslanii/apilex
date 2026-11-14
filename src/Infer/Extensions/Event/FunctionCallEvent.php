<?php

namespace AliAslani\Apilex\Infer\Extensions\Event;

use AliAslani\Apilex\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Apilex\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Apilex\Infer\Scope\Scope;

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
