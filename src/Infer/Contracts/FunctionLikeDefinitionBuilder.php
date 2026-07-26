<?php

namespace AliAslani\Scramble\Infer\Contracts;

use AliAslani\Scramble\Infer\Definition\FunctionLikeDefinition;

interface FunctionLikeDefinitionBuilder
{
    public function build(): FunctionLikeDefinition;
}
