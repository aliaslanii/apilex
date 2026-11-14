<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;

interface MethodReturnTypeExtension extends InferExtension
{
    public function shouldHandle(ObjectType $type): bool;

    public function getMethodReturnType(MethodCallEvent $event): ?Type;
}
