<?php

namespace AliAslani\Apilex\Infer\Handler;

use AliAslani\Apilex\Infer\Scope\Scope;
use PhpParser\Node;

interface CreatesScope
{
    public function createScope(Scope $scope, Node $node): Scope;
}
