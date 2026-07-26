<?php

namespace AliAslani\Scramble\Support;

use AliAslani\Scramble\Infer\Definition\FunctionLikeAstDefinition;
use AliAslani\Scramble\Infer\Scope\GlobalScope;
use AliAslani\Scramble\Infer\Services\ReferenceTypeResolver;
use AliAslani\Scramble\PhpDoc\PhpDocTypeHelper;
use AliAslani\Scramble\Support\Type\AbstractTypeVisitor;
use AliAslani\Scramble\Support\Type\ArrayItemType_;
use AliAslani\Scramble\Support\Type\BooleanType;
use AliAslani\Scramble\Support\Type\FloatType;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\IntegerType;
use AliAslani\Scramble\Support\Type\NullType;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Reference\CallableCallReferenceType;
use AliAslani\Scramble\Support\Type\StringType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeTraverser;
use AliAslani\Scramble\Support\Type\TypeWalker;
use AliAslani\Scramble\Support\Type\Union;
use AliAslani\Scramble\Support\Type\UnknownType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocNode;
use PHPStan\PhpDocParser\Ast\Type\TypeNode;

class RouteResponseTypeRetriever
{
    public function __construct(private RouteInfo $routeInfo) {}

    public function getResponseType(): ?Type
    {
        if (! $this->routeInfo->getActionType()) {
            return null;
        }

        if ($manuallyDefinedType = $this->getManuallyDefinedType()) {
            return $manuallyDefinedType;
        }

        return $this->getInferredType();
    }

    private function getManuallyDefinedType(): ?Type
    {
        if ($annotatedBodyType = $this->getAnnotatedBodyType()) {
            return $annotatedBodyType;
        }

        if ($phpDocType = $this->getMethodPhpDocReturnType()) {
            return $phpDocType;
        }

        return null;
    }

    private function getAnnotatedBodyType(): ?Type
    {
        $definition = $this->routeInfo->getActionDefinition();

        if (! $definition instanceof FunctionLikeAstDefinition) {
            return null;
        }

        $inferredTypeAttribute = $definition->getInferredReturnType();

        $types = $inferredTypeAttribute instanceof Union
            ? $inferredTypeAttribute->types
            : [$inferredTypeAttribute];

        $someReturnTypeHasBodyAnnotation = collect($types)->some(function (Type $type) {
            /** @var PhpDocNode $docNode */
            if (! $docNode = $type->getAttribute('docNode')) {
                return false;
            }

            return (bool) ($docNode->getVarTagValues()[0]->type ?? null);
        });

        if ($someReturnTypeHasBodyAnnotation) {
            return $inferredTypeAttribute;
        }

        return null;
    }

    private function getInferredType(): ?Type
    {
        if ($this->routeInfo->isClassBased()) {
            if (! $methodType = $this->routeInfo->getActionType()) {
                return null;
            }

            return (new ObjectType($this->routeInfo->className()))
                ->getMethodReturnType($methodType->name);
        }

        if (! $definition = $this->routeInfo->getActionDefinition()) {
            return null;
        }

        return ReferenceTypeResolver::getInstance()
            ->resolve(
                new GlobalScope,
                new CallableCallReferenceType($definition->type, [])
            );
    }

    private function getMethodPhpDocReturnType(): ?Type
    {
        if (! $phpDocReturnNode = $this->getDocReturnNode()) {
            return null;
        }

        $source = $phpDocReturnNode->getAttribute('source');

        $phpDocReturnType = PhpDocTypeHelper::toType($phpDocReturnNode);

        if ($source === 'response') {
            return $phpDocReturnType;
        }

        /*
         * The code below is used to add a backward compatibility for @return annotation support.
         */
        $inferredReturnType = $this->getInferredType();

        if (! $inferredReturnType || $inferredReturnType instanceof UnknownType) {
            return $phpDocReturnType;
        }

        if (
            $phpDocReturnType instanceof Generic
            && (new TypeWalker)->first($phpDocReturnType, fn (Type $t) => $t->isInstanceOf(JsonResource::class) || $t->isInstanceOf(Model::class))
        ) {
            return $phpDocReturnType;
        }

        $phpDocReturnTypeWeight = $phpDocReturnType ? $this->countKnownTypes($phpDocReturnType) : 0;
        $inferredReturnTypeWeight = $this->countKnownTypes($inferredReturnType);
        if ($phpDocReturnTypeWeight > $inferredReturnTypeWeight) {
            return $phpDocReturnType;
        }

        return null;
    }

    private function getDocReturnNode(): ?TypeNode
    {
        if (! $this->routeInfo->phpDoc()) {
            return null;
        }

        if (($responseType = $this->routeInfo->phpDoc()->getReturnTagValues('@response')[0] ?? null) && optional($responseType)->type) {
            $responseType->type->setAttribute('source', 'response');

            return $responseType->type;
        }

        if (($returnType = $this->routeInfo->phpDoc()->getReturnTagValues()[0] ?? null) && optional($returnType)->type) {
            return $returnType->type;
        }

        return null;
    }

    private function countKnownTypes(Type $type): int
    {
        $counterVisitor = new class extends AbstractTypeVisitor
        {
            public int $count = 0;

            public function leave(Type $type): ?Type
            {
                if (
                    $type instanceof ObjectType
                    || $type instanceof StringType
                    || $type instanceof IntegerType
                    || $type instanceof FloatType
                    || $type instanceof BooleanType
                    || $type instanceof NullType
                    /*
                     * Give some weight for keyed array item so when comparing `array<mixed>` to `array{foo: unknown}`,
                     * the keyed array is preferred.
                     */
                    || $type instanceof ArrayItemType_ && is_string($type->key)
                ) {
                    $this->count++;
                }

                return null;
            }
        };

        (new TypeTraverser([$counterVisitor]))->traverse($type);

        return $counterVisitor->count;
    }
}
