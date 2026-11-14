<?php

namespace AliAslani\Apilex\Contracts;

use AliAslani\Apilex\Configuration\SecurityDocumentationContext;
use AliAslani\Apilex\GeneratorConfig;

interface SecurityDocumentationStrategy
{
    public function configure(SecurityDocumentationContext $context): GeneratorConfig;
}
