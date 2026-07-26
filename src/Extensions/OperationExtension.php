<?php

namespace AliAslani\Scramble\Extensions;

use AliAslani\Scramble\Contracts\OperationTransformer;
use AliAslani\Scramble\GeneratorConfig;
use AliAslani\Scramble\Infer;
use AliAslani\Scramble\Support\Generator\Operation;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\RouteInfo;

abstract class OperationExtension implements OperationTransformer
{
    public function __construct(
        protected Infer $infer,
        protected TypeTransformer $openApiTransformer,
        protected GeneratorConfig $config
    ) {}

    abstract public function handle(Operation $operation, RouteInfo $routeInfo);
}
