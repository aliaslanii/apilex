<?php

namespace AliAslani\Scramble\Infer\Services;

use AliAslani\Scramble\Support\Type\AbstractTypeVisitor;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeHelper;
use AliAslani\Scramble\Support\Type\Union;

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
