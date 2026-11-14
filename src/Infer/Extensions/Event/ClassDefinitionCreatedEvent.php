<?php

namespace AliAslani\Apilex\Infer\Extensions\Event;

use AliAslani\Apilex\Infer\Definition\ClassDefinition;

class ClassDefinitionCreatedEvent
{
    public function __construct(
        public readonly string $name,
        public readonly ClassDefinition $classDefinition,
    ) {}
}
