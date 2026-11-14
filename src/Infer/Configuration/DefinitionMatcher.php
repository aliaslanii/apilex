<?php

namespace AliAslani\Apilex\Infer\Configuration;

interface DefinitionMatcher
{
    public function matches(string $class): bool;
}
