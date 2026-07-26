<?php

namespace AliAslani\Scramble\Support\Type\Contracts;

use AliAslani\Scramble\Support\Type\Type;

interface Generic
{
    /**
     * @return Type[]
     */
    public function getTypes(): array;
}
