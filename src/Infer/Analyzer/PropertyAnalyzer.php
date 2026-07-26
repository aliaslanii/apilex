<?php

namespace AliAslani\Scramble\Infer\Analyzer;

use AliAslani\Scramble\Infer\Context;
use AliAslani\Scramble\Infer\Definition\ClassDefinition;
use AliAslani\Scramble\Infer\Reflector\PropertyReflector;
use AliAslani\Scramble\Infer\Scope\Index;
use AliAslani\Scramble\Infer\Scope\NodeTypesResolver;
use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Infer\Scope\ScopeContext;
use AliAslani\Scramble\Infer\Services\FileNameResolver;
use AliAslani\Scramble\Infer\TypeInferer;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeHelper;
use Illuminate\Support\Arr;
use PhpParser\Node\PropertyItem;
use PhpParser\NodeTraverser;
use ReflectionProperty;

class PropertyAnalyzer
{
    public function __construct(private ReflectionProperty $reflectionProperty) {}

    public static function from(ReflectionProperty $reflectionProperty): self
    {
        return new self($reflectionProperty);
    }

    public function getDefaultType(): ?Type
    {
        if (! $this->reflectionProperty->hasDefaultValue()) {
            return null;
        }

        if ($astType = $this->getDefaultTypeFromAst()) {
            return $astType;
        }

        return TypeHelper::createTypeFromValue($this->reflectionProperty->getDefaultValue());
    }

    private function getDefaultTypeFromAst(): ?Type
    {
        $reflector = PropertyReflector::make($this->reflectionProperty->getDeclaringClass()->name, $this->reflectionProperty->name);

        $astNode = $reflector->getAstNode();
        if (! $astNode) {
            return null;
        }

        $propertyItem = collect($astNode->props)->first(fn (PropertyItem $p) => $p->name->name === $this->reflectionProperty->name);
        if (! $propertyItem instanceof PropertyItem) {
            return null;
        }

        $index = app(Index::class);
        $traverser = new NodeTraverser;
        $nameResolver = new FileNameResolver($reflector->getClassReflector()->getNameContext());
        $traverser->addVisitor($inferer = new TypeInferer(
            $index,
            $nameResolver,
            $scope = new Scope($index, new NodeTypesResolver, new ScopeContext(new ClassDefinition($this->reflectionProperty->getDeclaringClass()->name)), $nameResolver),
            Context::getInstance()->extensionsBroker->extensions,
        ));
        $traverser->traverse(Arr::wrap($propertyItem));

        if (! $propertyItem->default) {
            return null;
        }

        return $scope->getType($propertyItem->default);
    }
}
