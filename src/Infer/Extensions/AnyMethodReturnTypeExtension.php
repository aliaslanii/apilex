<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\AnyMethodCallEvent;
use AliAslani\Scramble\Support\Type\Type;

interface AnyMethodReturnTypeExtension extends InferExtension
{
    public function getMethodReturnType(AnyMethodCallEvent $event): ?Type;
}
