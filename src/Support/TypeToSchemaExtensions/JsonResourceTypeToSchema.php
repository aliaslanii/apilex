<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Infer;
use AliAslani\Apilex\Infer\Scope\GlobalScope;
use AliAslani\Apilex\Infer\Services\ReferenceTypeResolver;
use AliAslani\Apilex\OpenApiContext;
use AliAslani\Apilex\Support\Generator\ClassBasedReference;
use AliAslani\Apilex\Support\Generator\Components;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\Type\ArrayType;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\KeyedArrayType;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Reference\MethodCallReferenceType;
use AliAslani\Apilex\Support\Type\Type;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Resources\Json\ResourceResponse;

class JsonResourceTypeToSchema extends TypeToSchemaExtension
{
    use FlattensMergeValues;
    use MergesOpenApiObjects;

    public function __construct(
        Infer $infer,
        TypeTransformer $openApiTransformer,
        Components $components,
        protected OpenApiContext $openApiContext
    ) {
        parent::__construct($infer, $openApiTransformer, $components);
    }

    public function shouldHandle(Type $type)
    {
        return $type instanceof ObjectType
            && $type->isInstanceOf(JsonResource::class)
            && ! $type->isInstanceOf(ResourceCollection::class);
    }

    /**
     * @param  ObjectType  $type
     */
    public function toSchema(Type $type)
    {
        $type = $this->normalizeType($type);

        $array = ReferenceTypeResolver::getInstance()->resolve(
            new GlobalScope,
            new MethodCallReferenceType($type, 'toArray', arguments: []),
        );

        // The case when `toArray` is not defined.
        if ($array instanceof ArrayType) {
            return $this->openApiTransformer->transform($array);
        }

        if (! $array instanceof KeyedArrayType) {
            return $this->openApiTransformer->transform($array);
        }

        $array->items = $this->flattenMergeValues($array->items);
        $array->isList = KeyedArrayType::checkIsList($array->items);

        return $this->openApiTransformer->transform($array);
    }

    /**
     * @param  ObjectType  $type
     */
    public function toResponse(Type $type)
    {
        return $this->openApiTransformer->toResponse(
            $this->getResponseType($type)
        );
    }

    protected function normalizeType(ObjectType $type): Generic
    {
        return $type instanceof Generic ? $type : new Generic($type->name, [new \AliAslani\Apilex\Support\Type\UnknownType]);
    }

    protected function getResponseType(ObjectType $type): Type
    {
        return new Generic(ResourceResponse::class, [$type]);
    }

    public function reference(ObjectType $type)
    {
        return ClassBasedReference::create('schemas', $type->name, $this->components);
    }
}
