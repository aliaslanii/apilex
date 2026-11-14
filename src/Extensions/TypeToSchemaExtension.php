<?php

namespace AliAslani\Apilex\Extensions;

use AliAslani\Apilex\Infer;
use AliAslani\Apilex\Support\Generator\Components;
use AliAslani\Apilex\Support\Generator\Response;
use AliAslani\Apilex\Support\Generator\Types\Type as OpenApiType;
use AliAslani\Apilex\Support\Generator\Types\UnknownType;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\Type\Type;

abstract class TypeToSchemaExtension
{
    public function __construct(protected Infer $infer, protected TypeTransformer $openApiTransformer, protected Components $components) {}

    /**
     * @param  Type  $type  The type being transformed to schema.
     * @param  ?OpenApiType  $previousExtensionResult  The resulting schema from a previous extension.
     */
    public function toSchema(Type $type)
    {
        return new UnknownType;
    }

    /**
     * @param  Type  $type  The type being transformed to response.
     * @param  ?Response  $previousExtensionResult  The resulting response from a previous extension.
     */
    public function toResponse(Type $type)
    {
        return null;
    }
}
