<?php

namespace AliAslani\Scramble\Infer\Contracts;

use AliAslani\Scramble\Infer\Contracts\ClassDefinition as ClassDefinitionContract;
use AliAslani\Scramble\Infer\Definition\FunctionLikeDefinition;

interface Index
{
    public function getFunction(string $name): ?FunctionLikeDefinition;

    public function getClass(string $name): ?ClassDefinitionContract;
}
