<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\ReferenceResolutionEvent;
use AliAslani\Scramble\Support\Type\Type;

/** @internal */
interface ResolvingType
{
    public function resolve(ReferenceResolutionEvent $event): ?Type;
}
