<?php

namespace AliAslani\Apilex\Support\OperationExtensions\ParameterExtractor;

use AliAslani\Apilex\Support\OperationExtensions\RulesExtractor\ParametersExtractionResult;
use AliAslani\Apilex\Support\RouteInfo;

interface ParameterExtractor
{
    /**
     * @param  ParametersExtractionResult[]  $parameterExtractionResults
     * @return ParametersExtractionResult[]
     */
    public function handle(RouteInfo $routeInfo, array $parameterExtractionResults): array;
}
