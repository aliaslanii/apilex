<?php

namespace AliAslani\Scramble\Support\TypeToSchemaExtensions;

use AliAslani\Scramble\Extensions\TypeToSchemaExtension;
use AliAslani\Scramble\Support\Generator\Response;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\VoidType;

class VoidTypeToSchema extends TypeToSchemaExtension
{
    public function shouldHandle(Type $type)
    {
        return $type instanceof VoidType;
    }

    /**
     * @param  Generic  $type
     */
    public function toResponse(Type $type)
    {
        return Response::make(200);
    }
}
