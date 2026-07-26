<?php

namespace AliAslani\Scramble\Extensions;

use AliAslani\Scramble\Infer;
use AliAslani\Scramble\Support\Generator\Components;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\Type\Type;

abstract class ExceptionToResponseExtension
{
    protected Infer $infer;

    protected TypeTransformer $openApiTransformer;

    protected Components $components;

    public function __construct(Infer $infer, TypeTransformer $openApiTransformer, Components $components)
    {
        $this->infer = $infer;
        $this->openApiTransformer = $openApiTransformer;
        $this->components = $components;
    }

    public function toResponse(Type $type)
    {
        return null;
    }
}
