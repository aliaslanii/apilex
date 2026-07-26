<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Scramble\Support\Type\ObjectType;

interface MethodCallExceptionsExtension extends InferExtension
{
    public function shouldHandle(ObjectType $type): bool;

    /**
     * @return array<ObjectType>
     */
    public function getMethodCallExceptions(MethodCallEvent $event): array;
}
