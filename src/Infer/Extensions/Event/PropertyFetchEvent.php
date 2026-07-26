<?php

namespace AliAslani\Scramble\Infer\Extensions\Event;

use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Support\Type\ObjectType;

class PropertyFetchEvent
{
    public function __construct(
        public readonly ObjectType $instance,
        public readonly string $name,
        public readonly Scope $scope,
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
