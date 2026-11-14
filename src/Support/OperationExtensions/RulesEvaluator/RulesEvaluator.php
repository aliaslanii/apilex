<?php

namespace AliAslani\Apilex\Support\OperationExtensions\RulesEvaluator;

use AliAslani\Apilex\Exceptions\RulesEvaluationException;

interface RulesEvaluator
{
    /**
     * @return array<string, RuleSet>
     *
     * @throws RulesEvaluationException
     */
    public function handle(): array;
}
