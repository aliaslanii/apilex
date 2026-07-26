<?php

namespace AliAslani\Scramble\Support\OperationExtensions\RulesEvaluator;

use AliAslani\Scramble\Exceptions\RulesEvaluationException;

interface RulesEvaluator
{
    /**
     * @return array<string, RuleSet>
     *
     * @throws RulesEvaluationException
     */
    public function handle(): array;
}
