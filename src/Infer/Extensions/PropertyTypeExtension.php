<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\PropertyFetchEvent;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;

interface PropertyTypeExtension extends InferExtension
{
    public function shouldHandle(ObjectType $type): bool;

    public function getPropertyType(PropertyFetchEvent $event): ?Type;
}
