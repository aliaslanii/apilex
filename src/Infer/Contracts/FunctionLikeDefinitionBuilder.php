<?php

namespace AliAslani\Apilex\Infer\Contracts;

use AliAslani\Apilex\Infer\Definition\FunctionLikeDefinition;

interface FunctionLikeDefinitionBuilder
{
    public function build(): FunctionLikeDefinition;
}
