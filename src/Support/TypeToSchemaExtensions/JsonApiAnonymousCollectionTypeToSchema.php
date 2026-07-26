<?php

namespace AliAslani\Scramble\Support\TypeToSchemaExtensions;

use AliAslani\Scramble\Infer\Scope\GlobalScope;
use AliAslani\Scramble\Infer\Services\ReferenceTypeResolver;
use AliAslani\Scramble\Support\InferExtensions\JsonApiResourceCollectionMethodReturnTypeExtension;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Reference\MethodCallReferenceType;
use AliAslani\Scramble\Support\Type\Type;
use Illuminate\Http\Resources\JsonApi\AnonymousResourceCollection as JsonApiAnonymousResourceCollection;

/**
 * @see JsonApiAnonymousResourceCollection
 */
class JsonApiAnonymousCollectionTypeToSchema extends ResourceCollectionTypeToSchema
{
    public function shouldHandle(Type $type): bool
    {
        return $type instanceof ObjectType && $type->isInstanceOf(JsonApiAnonymousResourceCollection::class);
    }

    /**
     * @see JsonApiResourceCollectionMethodReturnTypeExtension::getMethodReturnType()
     */
    protected function getResponseType(ObjectType $type): Type
    {
        return ReferenceTypeResolver::getInstance()
            ->resolve(
                new GlobalScope,
                new MethodCallReferenceType($type, 'toResponse', [])
            );
    }
}
