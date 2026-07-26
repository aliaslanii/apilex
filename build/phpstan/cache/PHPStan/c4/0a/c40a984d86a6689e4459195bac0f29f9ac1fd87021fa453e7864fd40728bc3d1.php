<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/InferExtensions/AfterEloquentCollectionDefinitionCreatedExtension.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\InferExtensions\AfterEloquentCollectionDefinitionCreatedExtension
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-7ea0d6ace6db004eccf0f1b5284937336ba409e452d70168b86ec4f63ad41ac5',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/InferExtensions/AfterEloquentCollectionDefinitionCreatedExtension.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
    'name' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
    'shortName' => 'AfterEloquentCollectionDefinitionCreatedExtension',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Purely for performance improvements for cases, when mapping over eloquent collection
 * creates unneeded unions which in cases of nested map calls degrade performance.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 81,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'AliAslani\\Scramble\\Infer\\Extensions\\AfterClassDefinitionCreatedExtension',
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
      'shouldHandle' => 
      array (
        'name' => 'shouldHandle',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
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
            'startLine' => 22,
            'endLine' => 22,
            'startColumn' => 34,
            'endColumn' => 45,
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
        'startLine' => 22,
        'endLine' => 25,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'aliasName' => NULL,
      ),
      'afterClassDefinitionCreated' => 
      array (
        'name' => 'afterClassDefinitionCreated',
        'parameters' => 
        array (
          'event' => 
          array (
            'name' => 'event',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Infer\\Extensions\\Event\\ClassDefinitionCreatedEvent',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 27,
            'endLine' => 27,
            'startColumn' => 49,
            'endColumn' => 82,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 27,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'aliasName' => NULL,
      ),
      'buildMapMethodDefinition' => 
      array (
        'name' => 'buildMapMethodDefinition',
        'parameters' => 
        array (
          'tKey' => 
          array (
            'name' => 'tKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\TemplateType',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 38,
            'endLine' => 38,
            'startColumn' => 47,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'tModel' => 
          array (
            'name' => 'tModel',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\TemplateType',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 38,
            'endLine' => 38,
            'startColumn' => 67,
            'endColumn' => 86,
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
            'name' => 'AliAslani\\Scramble\\Support\\InferExtensions\\ShallowFunctionDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 38,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'aliasName' => NULL,
      ),
      'buildMapWithKeysMethodDefinition' => 
      array (
        'name' => 'buildMapWithKeysMethodDefinition',
        'parameters' => 
        array (
          'tKey' => 
          array (
            'name' => 'tKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\TemplateType',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 58,
            'endLine' => 58,
            'startColumn' => 55,
            'endColumn' => 72,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'tModel' => 
          array (
            'name' => 'tModel',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\TemplateType',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 58,
            'endLine' => 58,
            'startColumn' => 75,
            'endColumn' => 94,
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
            'name' => 'AliAslani\\Scramble\\Support\\InferExtensions\\ShallowFunctionDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 58,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\AfterEloquentCollectionDefinitionCreatedExtension',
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