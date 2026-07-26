<?php

namespace AliAslani\Scramble\Contracts;

use AliAslani\Scramble\Support\RuleTransforming\NormalizedRule;
use AliAslani\Scramble\Support\RuleTransforming\RuleTransformerContext;
use AliAslani\Scramble\Support\RuleTransforming\SchemaBag;

interface AllRulesSchemasTransformer
{
    public function shouldHandle(NormalizedRule $rule): bool;

    public function transformAll(SchemaBag $schemaBag, NormalizedRule $rule, RuleTransformerContext $context): void;
}
