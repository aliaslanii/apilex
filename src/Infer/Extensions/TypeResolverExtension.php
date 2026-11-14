<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\ReferenceResolutionEvent;
use AliAslani\Apilex\Support\Type\Type;

/** @internal */
interface TypeResolverExtension extends InferExtension
{
    public function resolve(ReferenceResolutionEvent $event): ?Type;
}
