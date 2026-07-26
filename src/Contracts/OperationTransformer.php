<?php

namespace AliAslani\Scramble\Contracts;

use AliAslani\Scramble\Support\Generator\Operation;
use AliAslani\Scramble\Support\RouteInfo;

interface OperationTransformer
{
    public function handle(Operation $operation, RouteInfo $routeInfo);
}
