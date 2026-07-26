<?php

namespace AliAslani\Scramble\Infer\Handler;

use AliAslani\Scramble\Infer\Scope\Scope;
use PhpParser\Node;

interface CreatesScope
{
    public function createScope(Scope $scope, Node $node): Scope;
}
