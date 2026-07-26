<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\ReferenceResolutionEvent;
use AliAslani\Scramble\Support\Type\Type;

/** @internal */
interface TypeResolverExtension extends InferExtension
{
    public function resolve(ReferenceResolutionEvent $event): ?Type;
}
