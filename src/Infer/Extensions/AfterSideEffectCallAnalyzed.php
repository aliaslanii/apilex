<?php

namespace AliAslani\Scramble\Infer\Extensions;

use AliAslani\Scramble\Infer\Extensions\Event\SideEffectCallEvent;

interface AfterSideEffectCallAnalyzed extends InferExtension
{
    public function shouldHandle(SideEffectCallEvent $event): bool;

    public function afterSideEffectCallAnalyzed(SideEffectCallEvent $event);
}
