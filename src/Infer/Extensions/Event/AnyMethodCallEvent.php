<?php

namespace AliAslani\Apilex\Infer\Extensions\Event;

use AliAslani\Apilex\Infer\Contracts\ArgumentTypeBag;
use AliAslani\Apilex\Infer\Definition\ClassDefinition;
use AliAslani\Apilex\Infer\Extensions\Event\Concerns\ArgumentTypesAware;
use AliAslani\Apilex\Infer\Scope\Scope;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;

class AnyMethodCallEvent
{
    use ArgumentTypesAware;

    public function __construct(
        public readonly Type $instance,
        public readonly string $name,
        public readonly Scope $scope,
        public readonly ArgumentTypeBag $arguments,
        public readonly ?string $methodDefiningClassName,
    ) {}

    public function getDefinition(): ?ClassDefinition
    {
        return $this->instance instanceof ObjectType
            ? $this->scope->index->getClass($this->instance->name)
            : null;
    }

    public function getInstance(): Type
    {
        return $this->instance;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
