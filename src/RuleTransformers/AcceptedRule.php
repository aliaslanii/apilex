<?php

namespace AliAslani\Apilex\RuleTransformers;

use AliAslani\Apilex\Contracts\RuleTransformer;
use AliAslani\Apilex\Support\Generator\Types\MixedType;
use AliAslani\Apilex\Support\Generator\Types\Type;
use AliAslani\Apilex\Support\RuleTransforming\NormalizedRule;
use AliAslani\Apilex\Support\RuleTransforming\RuleTransformerContext;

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
