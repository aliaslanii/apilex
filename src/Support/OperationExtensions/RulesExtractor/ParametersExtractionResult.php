<?php

namespace AliAslani\Apilex\Support\OperationExtensions\RulesExtractor;

use AliAslani\Apilex\Support\Generator\Parameter;

/**
 * @internal
 */
class ParametersExtractionResult
{
    /**
     * @param  Parameter[]  $parameters
     */
    public function __construct(
        public array $parameters,
        public ?string $schemaName = null,
        public ?string $description = null,
        public ?string $sourceClass = null,
    ) {}
}
