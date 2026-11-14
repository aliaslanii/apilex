<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\ClassDefinitionCreatedEvent;

interface AfterClassDefinitionCreatedExtension extends InferExtension
{
    public function shouldHandle(string $name): bool;

    public function afterClassDefinitionCreated(ClassDefinitionCreatedEvent $event);
}
