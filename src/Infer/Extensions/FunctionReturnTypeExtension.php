<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\FunctionCallEvent;
use AliAslani\Apilex\Support\Type\Type;

interface FunctionReturnTypeExtension extends InferExtension
{
    public function shouldHandle(string $name): bool;

    public function getFunctionReturnType(FunctionCallEvent $event): ?Type;
}
