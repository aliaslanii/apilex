<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\StaticMethodCallEvent;
use AliAslani\Apilex\Support\Type\Type;

interface StaticMethodReturnTypeExtension extends InferExtension
{
    public function shouldHandle(string $name): bool;

    public function getStaticMethodReturnType(StaticMethodCallEvent $event): ?Type;
}
