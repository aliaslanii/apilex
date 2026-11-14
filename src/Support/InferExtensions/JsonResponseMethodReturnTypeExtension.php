<?php

namespace AliAslani\Apilex\Support\InferExtensions;

use AliAslani\Apilex\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Apilex\Infer\Extensions\MethodReturnTypeExtension;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;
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
