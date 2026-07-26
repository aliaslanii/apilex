<?php

namespace AliAslani\Scramble\Support\OperationExtensions\RulesExtractor;

use AliAslani\Scramble\Support\Generator\Parameter;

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
