<?php

namespace AliAslani\Scramble\Support\TypeToSchemaExtensions;

use AliAslani\Scramble\Extensions\TypeToSchemaExtension;
use AliAslani\Scramble\Infer;
use AliAslani\Scramble\OpenApiContext;
use AliAslani\Scramble\Support\Generator\Components;
use AliAslani\Scramble\Support\Generator\Response;
use AliAslani\Scramble\Support\Generator\Schema;
use AliAslani\Scramble\Support\Generator\TypeTransformer;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\Reference\MethodCallReferenceType;
use AliAslani\Scramble\Support\Type\Type;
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
