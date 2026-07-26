<?php

namespace AliAslani\Scramble\Infer\Extensions\Event\Concerns;

use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\UnknownType;

trait ArgumentTypesAware
{
    public function getArg(string $name, int $position, Type $default = new UnknownType): Type
    {
        return $this->arguments->get($name, $position, $default) ?: $default;
    }
}
