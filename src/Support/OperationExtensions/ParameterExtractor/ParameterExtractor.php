<?php

namespace AliAslani\Scramble\Support\OperationExtensions\ParameterExtractor;

use AliAslani\Scramble\Support\OperationExtensions\RulesExtractor\ParametersExtractionResult;
use AliAslani\Scramble\Support\RouteInfo;

interface ParameterExtractor
{
    /**
     * @param  ParametersExtractionResult[]  $parameterExtractionResults
     * @return ParametersExtractionResult[]
     */
    public function handle(RouteInfo $routeInfo, array $parameterExtractionResults): array;
}
