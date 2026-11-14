<?php

namespace AliAslani\Apilex\Infer\Extensions\Event\Concerns;

use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\UnknownType;

trait ArgumentTypesAware
{
    public function getArg(string $name, int $position, Type $default = new UnknownType): Type
    {
        return $this->arguments->get($name, $position, $default) ?: $default;
    }
}
