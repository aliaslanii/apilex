<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Scramble\Infer\Extensions\MethodReturnTypeExtension;
use AliAslani\Scramble\Support\Type\ArrayType;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\KeyedArrayType;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\UnknownType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceResponse;

class ResourceResponseMethodReturnTypeExtension implements MethodReturnTypeExtension
{
    public function shouldHandle(ObjectType $type): bool
    {
        return $type->isInstanceOf(ResourceResponse::class);
    }

    public function getMethodReturnType(MethodCallEvent $event): ?Type
    {
        if ($event->name !== 'toResponse') {
            return null;
        }

        $resourceType = $event->getInstance()->templateTypes[0] ?? null;
        if (! $resourceType) {
            return new Generic(JsonResponse::class, [new UnknownType, new UnknownType, new KeyedArrayType]);
        }

        return new Generic(JsonResponse::class, [
            new Generic(ResourceResponse::class, [$resourceType]),
            new UnknownType,
            new ArrayType,
        ]);
    }
}
