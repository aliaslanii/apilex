<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\FunctionCallEvent;
use AliAslani\Scramble\Support\Type\Type;

interface FunctionReturnTypeExtension extends InferExtension
{
    public function shouldHandle(string $name): bool;

    public function getFunctionReturnType(FunctionCallEvent $event): ?Type;
}
