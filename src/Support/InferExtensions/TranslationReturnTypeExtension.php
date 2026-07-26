<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\Extensions\Event\FunctionCallEvent;
use AliAslani\Scramble\Infer\Extensions\FunctionReturnTypeExtension;
use AliAslani\Scramble\Support\Type\StringType;
use AliAslani\Scramble\Support\Type\TranslatedStringType;
use AliAslani\Scramble\Support\Type\Type;

class TranslationReturnTypeExtension implements FunctionReturnTypeExtension
{
    public function shouldHandle(string $name): bool
    {
        return $name === '__';
    }

    public function getFunctionReturnType(FunctionCallEvent $event): ?Type
    {
        if (count($event->arguments) === 0) {
            return null;
        }

        if (count($event->arguments) >= 2) {
            return new StringType;
        }

        return new TranslatedStringType($event->getArg('key', 0));
    }
}
