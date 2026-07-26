<?php

namespace AliAslani\Scramble\Infer\Services;

use AliAslani\Scramble\Infer\Context;
use AliAslani\Scramble\Infer\Extensions\Event\ReferenceResolutionEvent;
use AliAslani\Scramble\Support\Type\AbstractTypeVisitor;
use AliAslani\Scramble\Support\Type\Contracts\LateResolvingType;
use AliAslani\Scramble\Support\Type\Type;

class LateTypeResolvingTypeVisitor extends AbstractTypeVisitor
{
    public function leave(Type $type): ?Type
    {
        if ($type instanceof LateResolvingType && $type->isResolvable()) {
            return $type->resolve();
        }

        if ($newType = Context::getInstance()->extensionsBroker->getResolvedType(new ReferenceResolutionEvent($type))) {
            return $newType;
        }

        return null;
    }
}
