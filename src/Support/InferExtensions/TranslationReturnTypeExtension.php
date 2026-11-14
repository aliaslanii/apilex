<?php

namespace AliAslani\Apilex\Support\InferExtensions;

use AliAslani\Apilex\Infer\Extensions\Event\FunctionCallEvent;
use AliAslani\Apilex\Infer\Extensions\FunctionReturnTypeExtension;
use AliAslani\Apilex\Support\Type\StringType;
use AliAslani\Apilex\Support\Type\TranslatedStringType;
use AliAslani\Apilex\Support\Type\Type;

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
