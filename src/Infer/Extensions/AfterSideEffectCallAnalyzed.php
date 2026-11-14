<?php

namespace AliAslani\Apilex\Infer\Extensions;

use AliAslani\Apilex\Infer\Extensions\Event\SideEffectCallEvent;

interface AfterSideEffectCallAnalyzed extends InferExtension
{
    public function shouldHandle(SideEffectCallEvent $event): bool;

    public function afterSideEffectCallAnalyzed(SideEffectCallEvent $event);
}
