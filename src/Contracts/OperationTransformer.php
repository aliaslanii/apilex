<?php

namespace AliAslani\Apilex\Contracts;

use AliAslani\Apilex\Support\Generator\Operation;
use AliAslani\Apilex\Support\RouteInfo;

interface OperationTransformer
{
    public function handle(Operation $operation, RouteInfo $routeInfo);
}
