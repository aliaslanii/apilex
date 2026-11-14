<?php

namespace AliAslani\Apilex\Contracts;

use AliAslani\Apilex\Support\Generator\Types\Type;
use AliAslani\Apilex\Support\RuleTransforming\NormalizedRule;
use AliAslani\Apilex\Support\RuleTransforming\RuleTransformerContext;

interface RuleTransformer
{
    public function shouldHandle(NormalizedRule $rule): bool;

    public function toSchema(Type $previous, NormalizedRule $rule, RuleTransformerContext $context): Type;
}
