<?php

namespace AliAslani\Scramble\Infer\Extensions\Event;

use AliAslani\Scramble\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Scramble\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Support\Type\ObjectType;

class MethodCallEvent
{
    use ArgumentTypesAware;

    public function __construct(
        public readonly ObjectType $instance,
        public readonly string $name,
        public readonly Scope $scope,
        public readonly ArgumentTypeBag $arguments,
        public readonly ?string $methodDefiningClassName,
    ) {}

    public function getDefinition()
    {
        return $this->scope->index->getClass($this->getInstance()->name);
    }

    public function getInstance()
    {
        return $this->instance;
    }

    public function getName()
    {
        return $this->name;
    }
}
