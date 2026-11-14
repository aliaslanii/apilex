<?php

namespace AliAslani\Apilex\Infer\Contracts;

use AliAslani\Apilex\Infer\Definition\ClassDefinition as ClassDefinitionData;
use AliAslani\Apilex\Infer\Definition\FunctionLikeDefinition;

interface ClassDefinition
{
    public function getMethod(string $name): ?FunctionLikeDefinition;

    public function getData(): ClassDefinitionData;
}
