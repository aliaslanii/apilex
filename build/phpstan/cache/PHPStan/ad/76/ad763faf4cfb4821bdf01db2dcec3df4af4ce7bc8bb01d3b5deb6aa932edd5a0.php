<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/TypeToSchemaExtensions/FlattensMergeValues.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\TypeToSchemaExtensions\FlattensMergeValues
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-d43f1aa42adc3f194c87a7718a4df72f0cbd1535cf4c0ed846c31bb9e0829da0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/TypeToSchemaExtensions/FlattensMergeValues.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
    'name' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
    'shortName' => 'FlattensMergeValues',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 166,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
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
      'flattenMergeValues' => 
      array (
        'name' => 'flattenMergeValues',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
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
            'startLine' => 26,
            'endLine' => 26,
            'startColumn' => 43,
            'endColumn' => 54,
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
 * @param  ArrayItemType_[]  $items
 * @return ArrayItemType_[]
 */',
        'startLine' => 26,
        'endLine' => 104,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'aliasName' => NULL,
      ),
      'flattenNestedKeyedArrayValues' => 
      array (
        'name' => 'flattenNestedKeyedArrayValues',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 106,
            'endLine' => 106,
            'startColumn' => 52,
            'endColumn' => 61,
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
            'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 106,
        'endLine' => 118,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'aliasName' => NULL,
      ),
      'removeMissingValueFromUnion' => 
      array (
        'name' => 'removeMissingValueFromUnion',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Union',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 120,
            'endLine' => 120,
            'startColumn' => 50,
            'endColumn' => 60,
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
            'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 120,
        'endLine' => 125,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'aliasName' => NULL,
      ),
      'isUnionWithMissingValue' => 
      array (
        'name' => 'isUnionWithMissingValue',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 130,
            'endLine' => 130,
            'startColumn' => 46,
            'endColumn' => 55,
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
        'docComment' => '/**
 * @phpstan-assert-if-true Union $type
 */',
        'startLine' => 130,
        'endLine' => 134,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'aliasName' => NULL,
      ),
      'getResourceType' => 
      array (
        'name' => 'getResourceType',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 140,
            'endLine' => 140,
            'startColumn' => 38,
            'endColumn' => 47,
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
            'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @todo Maybe does not belong here as simply provides a knowledge about locating a type in a json resource generics.
 * This is something similar to Scramble\'s PRO wrap handling logic.
 */',
        'startLine' => 140,
        'endLine' => 155,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'aliasName' => NULL,
      ),
      'isNullableResourceValue' => 
      array (
        'name' => 'isNullableResourceValue',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 157,
            'endLine' => 157,
            'startColumn' => 46,
            'endColumn' => 55,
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
        'startLine' => 157,
        'endLine' => 165,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\FlattensMergeValues',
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