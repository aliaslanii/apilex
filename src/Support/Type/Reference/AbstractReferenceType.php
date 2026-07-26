<?php

namespace AliAslani\Scramble\Support\Type\Reference;

use AliAslani\Scramble\Support\Type\AbstractType;
use AliAslani\Scramble\Support\Type\Type;

abstract class AbstractReferenceType extends AbstractType
{
    public function isSame(Type $type)
    {
        if (! $type instanceof static) {
            return false;
        }

        // @todo: revisit, maybe this either not optimal or there is a better way.
        return $type->toString() === $this->toString();
    }
}
