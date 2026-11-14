<?php

namespace AliAslani\Apilex\Infer\Contracts;

use AliAslani\Apilex\Infer\Contracts\ClassDefinition as ClassDefinitionContract;
use AliAslani\Apilex\Infer\Definition\FunctionLikeDefinition;

interface Index
{
    public function getFunction(string $name): ?FunctionLikeDefinition;

    public function getClass(string $name): ?ClassDefinitionContract;
}
