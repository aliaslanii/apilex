<?php

namespace AliAslani\Apilex\Infer\Services;

use AliAslani\Apilex\Infer\Context;
use AliAslani\Apilex\Infer\Extensions\Event\ReferenceResolutionEvent;
use AliAslani\Apilex\Support\Type\AbstractTypeVisitor;
use AliAslani\Apilex\Support\Type\Contracts\LateResolvingType;
use AliAslani\Apilex\Support\Type\Type;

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
