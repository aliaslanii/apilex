<?php

namespace AliAslani\Apilex\Infer\Analyzer;

use AliAslani\Apilex\Infer\Definition\ClassDefinition;
use AliAslani\Apilex\Infer\Definition\FunctionLikeDefinition;
use AliAslani\Apilex\Infer\DefinitionBuilders\FunctionLikeAstDefinitionBuilder;
use AliAslani\Apilex\Infer\Reflector\ClassReflector;
use AliAslani\Apilex\Infer\Scope\Index;
use AliAslani\Apilex\Infer\Services\FileNameResolver;

class MethodAnalyzer
{
    public function __construct(
        private Index $index,
        private ClassDefinition $classDefinition,
    ) {}

    public function analyze(FunctionLikeDefinition $methodDefinition, array $indexBuilders = [], bool $withSideEffects = false)
    {
        try {
            $node = $this->getClassReflector()->getMethod($methodDefinition->type->name)->getAstNode();
        } catch (\ReflectionException) {
            return null;
        }

        if (! $node) {
            return $methodDefinition;
        }

        return $this->classDefinition->methods[$methodDefinition->type->name] = (new FunctionLikeAstDefinitionBuilder(
            $methodDefinition->type->name,
            $node,
            $this->index,
            new FileNameResolver($this->getClassReflector()->getNameContext()),
            $this->classDefinition,
            $indexBuilders,
            $withSideEffects
        ))->build();
    }

    private function getClassReflector(): ClassReflector
    {
        return ClassReflector::make($this->classDefinition->name);
    }
}
