<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Scramble\Infer\Extensions\MethodReturnTypeExtension;
use AliAslani\Scramble\Support\Type\ArrayItemType_;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\KeyedArrayType;
use AliAslani\Scramble\Support\Type\Literal\LiteralStringType;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\UnknownType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceResponse;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class JsonApiResourceMethodReturnTypeExtension implements MethodReturnTypeExtension
{
    public function shouldHandle(ObjectType $type): bool
    {
        return $type->isInstanceOf(JsonApiResource::class);
    }

    public function getMethodReturnType(MethodCallEvent $event): ?Type
    {
        return match ($event->getName()) {
            'response', 'toResponse' => new Generic(JsonResponse::class, [
                new Generic(ResourceResponse::class, [$event->getInstance()]),
                new UnknownType,
                new KeyedArrayType([
                    new ArrayItemType_('Content-type', new LiteralStringType('application/vnd.api+json')),
                ]),
            ]),
            default => null,
        };
    }
}
