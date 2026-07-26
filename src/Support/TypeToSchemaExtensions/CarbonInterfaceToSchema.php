<?php

namespace AliAslani\Scramble\Support\TypeToSchemaExtensions;

use Carbon\CarbonInterface;
use AliAslani\Scramble\Extensions\TypeToSchemaExtension;
use AliAslani\Scramble\Support\Generator\Types\StringType;
use AliAslani\Scramble\Support\Type\Type;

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
