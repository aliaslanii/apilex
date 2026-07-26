<?php

namespace AliAslani\Scramble\Infer\Extensions\Event;

use AliAslani\Scramble\Support\Type\Type;

class ReferenceResolutionEvent
{
    public function __construct(
        public Type $type,
    ) {}
}
