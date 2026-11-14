<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Infer;
use AliAslani\Apilex\OpenApiContext;
use AliAslani\Apilex\Support\Generator\ClassBasedReference;
use AliAslani\Apilex\Support\Generator\Components;
use AliAslani\Apilex\Support\Generator\Reference;
use AliAslani\Apilex\Support\Generator\Response;
use AliAslani\Apilex\Support\Generator\Schema;
use AliAslani\Apilex\Support\Generator\Types\Type as OpenApiSchema;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class ArrayableToSchema extends TypeToSchemaExtension
{
    public function __construct(
        Infer $infer,
        TypeTransformer $openApiTransformer,
        Components $components,
        protected OpenApiContext $openApiContext
    ) {
        parent::__construct($infer, $openApiTransformer, $components);
    }

    public function shouldHandle(Type $type): bool
    {
        return $type instanceof ObjectType
            && $type->isInstanceOf(Arrayable::class)
            && ! $type->isInstanceOf(Collection::class) // prevents collections being documented in schemas
            && ((new \ReflectionClass($type->name))->isInstantiable()); // @phpstan-ignore argument.type
    }

    /**
     * @param  ObjectType  $type
     */
    public function toSchema(Type $type): OpenApiSchema
    {
        $this->infer->analyzeClass($type->name);

        $toArrayReturnType = $type->getMethodReturnType('toArray');

        return $this->openApiTransformer->transform($toArrayReturnType);
    }

    /**
     * @param  ObjectType  $type
     */
    public function toResponse(Type $type): ?Response
    {
        return Response::make(200)
            ->setContent(
                'application/json',
                Schema::fromType($this->openApiTransformer->transform($type)),
            )
            ->setDescription('`'.$this->openApiContext->references->schemas->uniqueName($type->name).'`');
    }

    public function reference(ObjectType $type): Reference
    {
        return ClassBasedReference::create('schemas', $type->name, $this->components);
    }
}
