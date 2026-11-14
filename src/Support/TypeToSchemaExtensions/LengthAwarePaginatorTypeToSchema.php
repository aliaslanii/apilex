<?php

namespace AliAslani\Apilex\Support\TypeToSchemaExtensions;

use AliAslani\Apilex\Extensions\TypeToSchemaExtension;
use AliAslani\Apilex\Infer;
use AliAslani\Apilex\OpenApiContext;
use AliAslani\Apilex\Support\Generator\Components;
use AliAslani\Apilex\Support\Generator\Response;
use AliAslani\Apilex\Support\Generator\Schema;
use AliAslani\Apilex\Support\Generator\TypeTransformer;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\Reference\MethodCallReferenceType;
use AliAslani\Apilex\Support\Type\Type;
use Illuminate\Pagination\LengthAwarePaginator;

class LengthAwarePaginatorTypeToSchema extends TypeToSchemaExtension
{
    use WithCollectedPaginatedItems;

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
        return $type instanceof Generic
            && $type->name === LengthAwarePaginator::class
            && $this->getCollectedType($type);
    }

    /**
     * @param  Generic  $type
     */
    public function toSchema(Type $type)
    {
        if (! $normalizedType = $this->toNormalizedPaginatorType(LengthAwarePaginator::class, $type)) {
            return null;
        }

        $paginatorArray = Infer\Services\ReferenceTypeResolver::getInstance()
            ->resolve(new Infer\Scope\GlobalScope, new MethodCallReferenceType(
                $normalizedType,
                'toArray',
                []
            ));

        return $this->openApiTransformer->transform($paginatorArray);
    }

    /**
     * @param  Generic  $type
     */
    public function toResponse(Type $type)
    {
        if (! $collectedType = $this->getCollectedType($type)) {
            return null;
        }

        return Response::make(200)
            ->setContent('application/json', Schema::fromType($this->openApiTransformer->transform($type)))
            ->setDescription('Paginated set of `'.$this->openApiContext->references->schemas->uniqueName($collectedType->name).'`');
    }
}
