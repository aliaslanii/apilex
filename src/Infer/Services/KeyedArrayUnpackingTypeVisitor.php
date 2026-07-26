<?php

namespace AliAslani\Scramble\Infer\Services;

use AliAslani\Scramble\Support\Type\AbstractTypeVisitor;
use AliAslani\Scramble\Support\Type\KeyedArrayType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeHelper;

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
