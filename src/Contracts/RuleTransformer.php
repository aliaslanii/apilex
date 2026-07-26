<?php

namespace AliAslani\Scramble\Contracts;

use AliAslani\Scramble\Support\Generator\Types\Type;
use AliAslani\Scramble\Support\RuleTransforming\NormalizedRule;
use AliAslani\Scramble\Support\RuleTransforming\RuleTransformerContext;

interface RuleTransformer
{
    public function shouldHandle(NormalizedRule $rule): bool;

    public function toSchema(Type $previous, NormalizedRule $rule, RuleTransformerContext $context): Type;
}
