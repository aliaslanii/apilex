<?php

namespace AliAslani\Apilex;

use AliAslani\Apilex\Configuration\InferConfig;
use AliAslani\Apilex\Infer\Analyzer\ClassAnalyzer;
use AliAslani\Apilex\Infer\Definition\ClassDefinition;
use AliAslani\Apilex\Infer\Scope\Index;

class Infer
{
    public function __construct(
        public Index $index,
        public InferConfig $config,
    ) {}

    public function analyzeClass(string $class): ClassDefinition
    {
        if (! $this->index->getClassDefinition($class)) {
            $this->index->registerClassDefinition(
                (new ClassAnalyzer($this->index))->analyze($class)
            );
        }

        return $this->index->getClassDefinition($class);
    }

    public function configure(): InferConfig
    {
        return $this->config;
    }
}
