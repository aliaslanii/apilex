<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Configuration/JsonApiConfig.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Configuration\JsonApiConfig
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-8cb4868081d117ed70ddf0353660331a1aabc43e0115e684a16fea0a0bc0c4ec',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Configuration/JsonApiConfig.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Configuration',
    'name' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
    'shortName' => 'JsonApiConfig',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 8,
    'endLine' => 24,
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
      'arraySerialization' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'implementingClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'name' => 'arraySerialization',
        'modifiers' => 2177,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Enums\\JsonApiArraySerialization',
            'isIdentifier' => false,
          ),
        ),
        'default' => 
        array (
          'code' => '\\AliAslani\\Scramble\\Enums\\JsonApiArraySerialization::Comma',
          'attributes' => 
          array (
            'startLine' => 11,
            'endLine' => 11,
            'startTokenPos' => 40,
            'startFilePos' => 291,
            'endTokenPos' => 42,
            'endFilePos' => 322,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 11,
        'endLine' => 11,
        'startColumn' => 9,
        'endColumn' => 104,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxRelationshipDepth' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'implementingClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'name' => 'maxRelationshipDepth',
        'modifiers' => 2177,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'int',
                  'isIdentifier' => true,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 12,
            'endLine' => 12,
            'startTokenPos' => 56,
            'startFilePos' => 378,
            'endTokenPos' => 56,
            'endFilePos' => 381,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 12,
        'endLine' => 12,
        'startColumn' => 9,
        'endColumn' => 57,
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
          'arraySerialization' => 
          array (
            'name' => 'arraySerialization',
            'default' => 
            array (
              'code' => '\\AliAslani\\Scramble\\Enums\\JsonApiArraySerialization::Comma',
              'attributes' => 
              array (
                'startLine' => 11,
                'endLine' => 11,
                'startTokenPos' => 40,
                'startFilePos' => 291,
                'endTokenPos' => 42,
                'endFilePos' => 322,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Enums\\JsonApiArraySerialization',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 11,
            'endLine' => 11,
            'startColumn' => 9,
            'endColumn' => 104,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'maxRelationshipDepth' => 
          array (
            'name' => 'maxRelationshipDepth',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 12,
                'endLine' => 12,
                'startTokenPos' => 56,
                'startFilePos' => 378,
                'endTokenPos' => 56,
                'endFilePos' => 381,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 12,
            'endLine' => 12,
            'startColumn' => 9,
            'endColumn' => 57,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 10,
        'endLine' => 13,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Configuration',
        'declaringClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'implementingClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'currentClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'aliasName' => NULL,
      ),
      'maxRelationshipDepth' => 
      array (
        'name' => 'maxRelationshipDepth',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return non-negative-int */',
        'startLine' => 16,
        'endLine' => 23,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Configuration',
        'declaringClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'implementingClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
        'currentClassName' => 'AliAslani\\Scramble\\Configuration\\JsonApiConfig',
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