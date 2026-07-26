<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/IndexBuilders/PaginatorsCandidatesBuilder.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\IndexBuilders\PaginatorsCandidatesBuilder
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-6bdaf08913e343b4bac057276f5605dc34b9ec0a93f0a7c96aa3320241906374',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/IndexBuilders/PaginatorsCandidatesBuilder.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\IndexBuilders',
    'name' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
    'shortName' => 'PaginatorsCandidatesBuilder',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @phpstan-type PaginatorsCandidatesIndexBag array{scope?: Scope, paginatorCandidates?: (Node\\Expr\\StaticCall|Node\\Expr\\MethodCall)[]}
 *
 * @implements IndexBuilder<PaginatorsCandidatesIndexBag>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 14,
    'endLine' => 46,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'AliAslani\\Scramble\\Support\\IndexBuilders\\IndexBuilder',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'bag' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'name' => 'bag',
        'modifiers' => 2177,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\Bag',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 19,
        'endLine' => 19,
        'startColumn' => 33,
        'endColumn' => 56,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'bag' => 
          array (
            'name' => 'bag',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\Bag',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 19,
            'endLine' => 19,
            'startColumn' => 33,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  Bag<PaginatorsCandidatesIndexBag>  $bag
 */',
        'startLine' => 19,
        'endLine' => 19,
        'startColumn' => 5,
        'endColumn' => 60,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\IndexBuilders',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'aliasName' => NULL,
      ),
      'afterAnalyzedNode' => 
      array (
        'name' => 'afterAnalyzedNode',
        'parameters' => 
        array (
          'scope' => 
          array (
            'name' => 'scope',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 21,
            'endLine' => 21,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'node' => 
          array (
            'name' => 'node',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 21,
            'endLine' => 21,
            'startColumn' => 53,
            'endColumn' => 62,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 21,
        'endLine' => 45,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\IndexBuilders',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\PaginatorsCandidatesBuilder',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));