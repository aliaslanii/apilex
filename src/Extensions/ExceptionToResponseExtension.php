<?php

namespace AliAslani\Apilex\Extensions;

use AliAslani\Apilex\Infer;
use AliAslani\Apilex\Support\Generator\Components;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\Type\Type;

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
