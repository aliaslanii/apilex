<?php

namespace AliAslani\Apilex\Support\Type\Contracts;

use AliAslani\Apilex\Support\Type\Type;

interface Generic
{
    /**
     * @return Type[]
     */
    public function getTypes(): array;
}
