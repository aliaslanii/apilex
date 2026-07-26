<?php

namespace AliAslani\Scramble\Infer\Contracts;

use AliAslani\Scramble\Infer\Definition\ClassDefinition as ClassDefinitionData;
use AliAslani\Scramble\Infer\Definition\FunctionLikeDefinition;

interface ClassDefinition
{
    public function getMethod(string $name): ?FunctionLikeDefinition;

    public function getData(): ClassDefinitionData;
}
