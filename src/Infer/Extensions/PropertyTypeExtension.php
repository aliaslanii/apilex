<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\PropertyFetchEvent;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;

interface PropertyTypeExtension extends InferExtension
{
    public function shouldHandle(ObjectType $type): bool;

    public function getPropertyType(PropertyFetchEvent $event): ?Type;
}
