<?php

namespace AliAslani\Scramble\Infer\Extensions\Event;

use AliAslani\Scramble\Infer\Definition\ClassDefinition;

class ClassDefinitionCreatedEvent
{
    public function __construct(
        public readonly string $name,
        public readonly ClassDefinition $classDefinition,
    ) {}
}
