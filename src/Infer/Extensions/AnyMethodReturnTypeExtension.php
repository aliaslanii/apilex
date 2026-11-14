<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\AnyMethodCallEvent;
use AliAslani\Apilex\Support\Type\Type;

interface AnyMethodReturnTypeExtension extends InferExtension
{
    public function getMethodReturnType(AnyMethodCallEvent $event): ?Type;
}
