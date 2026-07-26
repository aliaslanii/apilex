<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/TypeManagers/JsonApiResourceTypeManager.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\TypeManagers\JsonApiResourceTypeManager
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-a6c5f4ff12917bd17d5515b975411468dc69af13aec9a603e69407879c865b8b',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/TypeManagers/JsonApiResourceTypeManager.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\TypeManagers',
    'name' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
    'shortName' => 'JsonApiResourceTypeManager',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 15,
    'endLine' => 75,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'AliAslani\\Scramble\\Support\\TypeManagers\\ManagesProperties',
    ),
    'immediateConstants' => 
    array (
      'ORDERED_PROPERTY_TO_TEMPLATE_MAP' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'name' => 'ORDERED_PROPERTY_TO_TEMPLATE_MAP',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'resource\' => \'TResource\', \'additional\' => \'TAdditional\', \'jsonApiLinks\' => \'TJsonApiLinks\', \'jsonApiMeta\' => \'TJsonApiMeta\', \'usesRequestQueryString\' => \'TUsesRequestQueryString\', \'includesPreviouslyLoadedRelationships\' => \'TIncludesPreviouslyLoadedRelationships\', \'loadedRelationshipsMap\' => \'TLoadedRelationshipsMap\', \'loadedRelationshipIdentifiers\' => \'TLoadedRelationshipIdentifiers\']',
          'attributes' => 
          array (
            'startLine' => 23,
            'endLine' => 32,
            'startTokenPos' => 71,
            'startFilePos' => 853,
            'endTokenPos' => 129,
            'endFilePos' => 1313,
          ),
        ),
        'docComment' => '/**
 * All templates of JsonApiResource in order, including those inherited from JsonResource.
 * The order must match the templateTypes array built by AfterJson*DefinitionCreatedExtension.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 23,
        'endLine' => 32,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'createType' => 
      array (
        'name' => 'createType',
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
            'startLine' => 35,
            'endLine' => 35,
            'startColumn' => 9,
            'endColumn' => 20,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'resource' => 
          array (
            'name' => 'resource',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\MixedType()',
              'attributes' => 
              array (
                'startLine' => 36,
                'endLine' => 36,
                'startTokenPos' => 150,
                'startFilePos' => 1396,
                'endTokenPos' => 152,
                'endFilePos' => 1408,
              ),
            ),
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
            'startLine' => 36,
            'endLine' => 36,
            'startColumn' => 9,
            'endColumn' => 38,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'additional' => 
          array (
            'name' => 'additional',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\MixedType()',
              'attributes' => 
              array (
                'startLine' => 37,
                'endLine' => 37,
                'startTokenPos' => 161,
                'startFilePos' => 1438,
                'endTokenPos' => 163,
                'endFilePos' => 1450,
              ),
            ),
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
            'startLine' => 37,
            'endLine' => 37,
            'startColumn' => 9,
            'endColumn' => 40,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'jsonApiLinks' => 
          array (
            'name' => 'jsonApiLinks',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\KeyedArrayType()',
              'attributes' => 
              array (
                'startLine' => 38,
                'endLine' => 38,
                'startTokenPos' => 172,
                'startFilePos' => 1482,
                'endTokenPos' => 174,
                'endFilePos' => 1499,
              ),
            ),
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
            'startLine' => 38,
            'endLine' => 38,
            'startColumn' => 9,
            'endColumn' => 47,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
          'jsonApiMeta' => 
          array (
            'name' => 'jsonApiMeta',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\KeyedArrayType()',
              'attributes' => 
              array (
                'startLine' => 39,
                'endLine' => 39,
                'startTokenPos' => 183,
                'startFilePos' => 1530,
                'endTokenPos' => 185,
                'endFilePos' => 1547,
              ),
            ),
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
            'startLine' => 39,
            'endLine' => 39,
            'startColumn' => 9,
            'endColumn' => 46,
            'parameterIndex' => 4,
            'isOptional' => true,
          ),
          'usesRequestQueryString' => 
          array (
            'name' => 'usesRequestQueryString',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\Literal\\LiteralBooleanType(true)',
              'attributes' => 
              array (
                'startLine' => 40,
                'endLine' => 40,
                'startTokenPos' => 194,
                'startFilePos' => 1589,
                'endTokenPos' => 199,
                'endFilePos' => 1616,
              ),
            ),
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
            'startLine' => 40,
            'endLine' => 40,
            'startColumn' => 9,
            'endColumn' => 67,
            'parameterIndex' => 5,
            'isOptional' => true,
          ),
          'includesPreviouslyLoadedRelationships' => 
          array (
            'name' => 'includesPreviouslyLoadedRelationships',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\Literal\\LiteralBooleanType(false)',
              'attributes' => 
              array (
                'startLine' => 41,
                'endLine' => 41,
                'startTokenPos' => 208,
                'startFilePos' => 1673,
                'endTokenPos' => 213,
                'endFilePos' => 1701,
              ),
            ),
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
            'startLine' => 41,
            'endLine' => 41,
            'startColumn' => 9,
            'endColumn' => 83,
            'parameterIndex' => 6,
            'isOptional' => true,
          ),
          'loadedRelationshipsMap' => 
          array (
            'name' => 'loadedRelationshipsMap',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\MixedType()',
              'attributes' => 
              array (
                'startLine' => 42,
                'endLine' => 42,
                'startTokenPos' => 222,
                'startFilePos' => 1743,
                'endTokenPos' => 224,
                'endFilePos' => 1755,
              ),
            ),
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
            'startLine' => 42,
            'endLine' => 42,
            'startColumn' => 9,
            'endColumn' => 52,
            'parameterIndex' => 7,
            'isOptional' => true,
          ),
          'loadedRelationshipIdentifiers' => 
          array (
            'name' => 'loadedRelationshipIdentifiers',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Type\\KeyedArrayType()',
              'attributes' => 
              array (
                'startLine' => 43,
                'endLine' => 43,
                'startTokenPos' => 233,
                'startFilePos' => 1804,
                'endTokenPos' => 235,
                'endFilePos' => 1821,
              ),
            ),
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
            'startLine' => 43,
            'endLine' => 43,
            'startColumn' => 9,
            'endColumn' => 64,
            'parameterIndex' => 8,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Support\\Type\\Generic',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 34,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeManagers',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'aliasName' => NULL,
      ),
      'normalizeType' => 
      array (
        'name' => 'normalizeType',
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
                'name' => 'AliAslani\\Scramble\\Support\\Type\\ObjectType',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 57,
            'endLine' => 57,
            'startColumn' => 35,
            'endColumn' => 50,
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
            'name' => 'AliAslani\\Scramble\\Support\\Type\\Generic',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 57,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeManagers',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeManagers\\JsonApiResourceTypeManager',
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