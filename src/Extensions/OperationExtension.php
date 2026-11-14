<?php

namespace AliAslani\Apilex\Extensions;

use AliAslani\Apilex\Contracts\OperationTransformer;
use AliAslani\Apilex\GeneratorConfig;
use AliAslani\Apilex\Infer;
use AliAslani\Apilex\Support\Generator\Operation;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\RouteInfo;

abstract class OperationExtension implements OperationTransformer
{
    public function __construct(
        protected Infer $infer,
        protected TypeTransformer $openApiTransformer,
        protected GeneratorConfig $config
    ) {}

    abstract public function handle(Operation $operation, RouteInfo $routeInfo);
}
