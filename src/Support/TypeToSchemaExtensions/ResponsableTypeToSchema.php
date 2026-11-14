<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Infer\Scope\GlobalScope;
use AliAslani\Apilex\Infer\Services\ReferenceTypeResolver;
use AliAslani\Apilex\Support\Generator\Reference;
use AliAslani\Apilex\Support\Generator\Response;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Reference\MethodCallReferenceType;
use AliAslani\Apilex\Support\Type\Type;
use Illuminate\Contracts\Support\Responsable;

class ResponsableTypeToSchema extends TypeToSchemaExtension
{
    public function shouldHandle(Type $type): bool
    {
        return $type instanceof ObjectType
            && $type->isInstanceOf(Responsable::class);
    }

    /**
     * @param  ObjectType  $type
     */
    public function toResponse(Type $type): Response|Reference|null
    {
        $responseType = ReferenceTypeResolver::getInstance()
            ->resolve(
                new GlobalScope,
                new MethodCallReferenceType($type, 'toResponse', []),
            );

        return $this->openApiTransformer->toResponse($responseType);
    }
}
