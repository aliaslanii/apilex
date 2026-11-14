<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Support\EnumTransformer;
use AliAslani\Apilex\Support\Generator\ClassBasedReference;
use AliAslani\Apilex\Support\Generator\Reference;
use AliAslani\Apilex\Support\Generator\Types as OpenApi;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;

class EnumToSchema extends TypeToSchemaExtension
{
    public function shouldHandle(Type $type): bool
    {
        return function_exists('enum_exists')
            && $type instanceof ObjectType
            && enum_exists($type->name);
    }

    /**
     * @param  ObjectType  $type
     */
    public function toSchema(Type $type): OpenApi\Type
    {
        return EnumTransformer::make($type->name)->transform();
    }

    public function reference(ObjectType $type): Reference
    {
        return ClassBasedReference::create('schemas', $type->name, $this->components);
    }
}
