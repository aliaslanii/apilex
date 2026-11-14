<?php

namespace AliAslani\Apilex\Infer\Extensions\Event;

use AliAslani\Apilex\Support\Type\Type;

class ReferenceResolutionEvent
{
    public function __construct(
        public Type $type,
    ) {}
}
