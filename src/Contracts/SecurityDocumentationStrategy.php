<?php

namespace AliAslani\Scramble\Contracts;

use AliAslani\Scramble\Configuration\SecurityDocumentationContext;
use AliAslani\Scramble\GeneratorConfig;

interface SecurityDocumentationStrategy
{
    public function configure(SecurityDocumentationContext $context): GeneratorConfig;
}
