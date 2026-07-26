<?php

namespace AliAslani\Scramble\RuleTransformers;

use AliAslani\Scramble\Contracts\RuleTransformer;
use AliAslani\Scramble\Support\Generator\Types\MixedType;
use AliAslani\Scramble\Support\Generator\Types\Type;
use AliAslani\Scramble\Support\RuleTransforming\NormalizedRule;
use AliAslani\Scramble\Support\RuleTransforming\RuleTransformerContext;

class AcceptedRule implements RuleTransformer
{
    public function shouldHandle(NormalizedRule $rule): bool
    {
        return $rule->is('accepted');
    }

    public function toSchema(Type $previous, NormalizedRule $rule, RuleTransformerContext $context): Type
    {
        return (new MixedType)
            ->addProperties($previous)
            ->enum(['yes', 'on', '1', 1, 'true', true]);
    }
}
