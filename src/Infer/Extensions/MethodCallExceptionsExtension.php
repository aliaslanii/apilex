<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Apilex\Support\Type\ObjectType;

interface MethodCallExceptionsExtension extends InferExtension
{
    public function shouldHandle(ObjectType $type): bool;

    /**
     * @return array<ObjectType>
     */
    public function getMethodCallExceptions(MethodCallEvent $event): array;
}
