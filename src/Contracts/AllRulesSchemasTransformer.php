<?php

namespace AliAslani\Apilex\Contracts;

use AliAslani\Apilex\Support\RuleTransforming\NormalizedRule;
use AliAslani\Apilex\Support\RuleTransforming\RuleTransformerContext;
use AliAslani\Apilex\Support\RuleTransforming\SchemaBag;

interface AllRulesSchemasTransformer
{
    public function shouldHandle(NormalizedRule $rule): bool;

    public function transformAll(SchemaBag $schemaBag, NormalizedRule $rule, RuleTransformerContext $context): void;
}
