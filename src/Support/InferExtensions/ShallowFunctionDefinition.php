<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\Definition\FunctionLikeDefinition;
use AliAslani\Scramble\Support\Type\FunctionType;
use AliAslani\Scramble\Support\Type\Generic;

class ShallowFunctionDefinition extends FunctionLikeDefinition
{
    public function __construct(
        public FunctionType $type,
        public array $argumentsDefaults = [],
        public ?string $definingClassName = null,
        public bool $isStatic = false,
        public ?Generic $selfOutType = null,
    ) {
        parent::__construct($this->type, $this->argumentsDefaults, $this->definingClassName, $this->isStatic);
        $this->isFullyAnalyzed = true;
    }

    public function getSelfOutType(): ?Generic
    {
        return $this->selfOutType;
    }

    public function copyFromParent(): self
    {
        $copy = clone $this;
        $copy->type = $copy->type->clone();

        return $copy;
    }
}
