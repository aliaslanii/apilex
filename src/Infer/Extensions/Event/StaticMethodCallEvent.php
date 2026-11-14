<?php

namespace AliAslani\Apilex\Infer\Extensions\Event;

use AliAslani\Apilex\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Apilex\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Apilex\Infer\Scope\Scope;

class StaticMethodCallEvent
{
    use ArgumentTypesAware;

    public function __construct(
        public readonly string $callee,
        public readonly string $name,
        public readonly Scope $scope,
        public readonly ArgumentTypeBag $arguments,
    ) {}

    public function getDefinition()
    {
        return $this->scope->index->getClass($this->getCallee());
    }

    public function getCallee()
    {
        return $this->callee;
    }

    public function getName()
    {
        return $this->name;
    }
}
