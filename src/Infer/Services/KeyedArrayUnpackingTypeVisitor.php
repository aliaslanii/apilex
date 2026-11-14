<?php

namespace AliAslani\Apilex\Infer\Services;

use AliAslani\Apilex\Support\Type\AbstractTypeVisitor;
use AliAslani\Apilex\Support\Type\KeyedArrayType;
use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\TypeHelper;

class KeyedArrayUnpackingTypeVisitor extends AbstractTypeVisitor
{
    public function leave(Type $type): ?Type
    {
        if (! $type instanceof KeyedArrayType) {
            return null;
        }

        return TypeHelper::unpackIfArray($type);
    }
}
