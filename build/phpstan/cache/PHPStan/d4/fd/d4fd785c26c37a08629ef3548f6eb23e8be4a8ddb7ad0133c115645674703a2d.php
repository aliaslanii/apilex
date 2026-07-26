<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/OperationExtensions/DeprecationExtension.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\OperationExtensions\DeprecationExtension
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-e2531065682c87df59a773a7f343b59832b6e3318e055d36de32280003073643',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/OperationExtensions/DeprecationExtension.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions',
    'name' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
    'shortName' => 'DeprecationExtension',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Extension to add deprecation notice to the operation description
 * Skips if method is not deprecated
 * If a whole class is deprecated, all methods are deprecated, only add the description if exists
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 19,
    'endLine' => 80,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'AliAslani\\Scramble\\Extensions\\OperationExtension',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'operation' => 
          array (
            'name' => 'operation',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\Operation',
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
            'startColumn' => 28,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'routeInfo' => 
          array (
            'name' => 'routeInfo',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\RouteInfo',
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
            'startColumn' => 50,
            'endColumn' => 69,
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
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'aliasName' => NULL,
      ),
      'isExplicitlyMarkedNotDeprecated' => 
      array (
        'name' => 'isExplicitlyMarkedNotDeprecated',
        'parameters' => 
        array (
          'routeInfo' => 
          array (
            'name' => 'routeInfo',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\RouteInfo',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 52,
            'endLine' => 52,
            'startColumn' => 56,
            'endColumn' => 75,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 52,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'aliasName' => NULL,
      ),
      'getClassDeprecatedTagValues' => 
      array (
        'name' => 'getClassDeprecatedTagValues',
        'parameters' => 
        array (
          'fqdn' => 
          array (
            'name' => 'fqdn',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 61,
            'endLine' => 61,
            'startColumn' => 52,
            'endColumn' => 63,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array<DeprecatedTagValueNode>
 */',
        'startLine' => 61,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'aliasName' => NULL,
      ),
      'generateDescription' => 
      array (
        'name' => 'generateDescription',
        'parameters' => 
        array (
          'deprecatedTagValues' => 
          array (
            'name' => 'deprecatedTagValues',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 76,
            'endLine' => 76,
            'startColumn' => 42,
            'endColumn' => 67,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  array<DeprecatedTagValueNode>  $deprecatedTagValues
 */',
        'startLine' => 76,
        'endLine' => 79,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\DeprecationExtension',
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