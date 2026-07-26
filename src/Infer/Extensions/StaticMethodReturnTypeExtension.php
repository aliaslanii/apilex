<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\StaticMethodCallEvent;
use AliAslani\Scramble\Support\Type\Type;

interface StaticMethodReturnTypeExtension extends InferExtension
{
    public function shouldHandle(string $name): bool;

    public function getStaticMethodReturnType(StaticMethodCallEvent $event): ?Type;
}
