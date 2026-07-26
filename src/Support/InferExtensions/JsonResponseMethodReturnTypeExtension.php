<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Scramble\Infer\Extensions\MethodReturnTypeExtension;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;
use Symfony\Component\HttpFoundation\JsonResponse;

class JsonResponseMethodReturnTypeExtension implements MethodReturnTypeExtension
{
    public function shouldHandle(ObjectType $type): bool
    {
        return $type->isInstanceOf(JsonResponse::class);
    }

    public function getMethodReturnType(MethodCallEvent $event): ?Type
    {
        return match ($event->name) {
            'setData' => tap($event->getInstance(), function (Generic $instance) use ($event) {
                $instance->templateTypes[0] = $event->getArg('data', 0);
            }),
            default => null,
        };
    }
}
