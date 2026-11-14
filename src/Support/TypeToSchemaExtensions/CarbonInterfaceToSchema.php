<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Support\Generator\Types\StringType;
use AliAslani\Apilex\Support\Type\Type;
use Carbon\CarbonInterface;

class CarbonInterfaceToSchema extends TypeToSchemaExtension
{
    public function shouldHandle(Type $type): bool
    {
        return $type->isInstanceOf(CarbonInterface::class);
    }

    public function toSchema(Type $type): StringType
    {
        return (new StringType)->format('date-time');
    }
}
