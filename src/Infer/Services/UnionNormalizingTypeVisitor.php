<?php

namespace AliAslani\Apilex\Infer\Services;

use AliAslani\Apilex\Support\Type\AbstractTypeVisitor;
use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\TypeHelper;
use AliAslani\Apilex\Support\Type\Union;

class UnionNormalizingTypeVisitor extends AbstractTypeVisitor
{
    public function leave(Type $type): ?Type
    {
        if (! $type instanceof Union) {
            return null;
        }

        return TypeHelper::mergeTypes(...$type->types)
            ->setOriginal($type->getOriginal())
            ->mergeAttributes($type->attributes())
            ->widen();
    }
}
