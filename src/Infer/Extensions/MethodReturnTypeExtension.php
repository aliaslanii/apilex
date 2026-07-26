<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;

interface MethodReturnTypeExtension extends InferExtension
{
    public function shouldHandle(ObjectType $type): bool;

    public function getMethodReturnType(MethodCallEvent $event): ?Type;
}
