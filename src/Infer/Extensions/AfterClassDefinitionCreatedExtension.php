<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\ClassDefinitionCreatedEvent;

interface AfterClassDefinitionCreatedExtension extends InferExtension
{
    public function shouldHandle(string $name): bool;

    public function afterClassDefinitionCreated(ClassDefinitionCreatedEvent $event);
}
