<?php

namespace AliAslani\Scramble\Support\OperationExtensions\RulesExtractor;

use AliAslani\Scramble\Support\Generator\Parameter;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\OperationExtensions\ParameterExtractor\RulesDocumentationRetriever;
use PhpParser\Node;

trait GeneratesParametersFromRules
{
    /**
     * @param  array<string, RuleSet>  $rules
     * @param  Node[]|RulesDocumentationRetriever  $rulesDocsRetriever
     * @return Parameter[]
     */
    private function makeParameters($rules, TypeTransformer $typeTransformer, array|RulesDocumentationRetriever $rulesDocsRetriever = [], string $in = 'query'): array
    {
        return (new RulesToParameters($rules, $rulesDocsRetriever, $typeTransformer, $in))->mergeDotNotatedKeys(false)->handle();
    }
}
