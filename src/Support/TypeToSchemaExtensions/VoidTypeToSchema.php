<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Support\Generator\Response;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\VoidType;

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
