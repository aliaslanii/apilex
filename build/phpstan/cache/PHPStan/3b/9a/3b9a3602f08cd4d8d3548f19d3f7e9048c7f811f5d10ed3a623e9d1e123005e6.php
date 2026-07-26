<?php declare(strict_types = 1);

// osfsl-/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/JsonApi/Concerns/ResolvesJsonApiElements.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Illuminate\Http\Resources\JsonApi\Concerns\ResolvesJsonApiElements
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-80226b18dcd3f90eefa1734facf0bbe8612369bffe1146ada460056e5842a187-8.4.23-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/JsonApi/Concerns/ResolvesJsonApiElements.php',
      ),
    ),
    'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
    'name' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
    'shortName' => 'ResolvesJsonApiElements',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 26,
    'endLine' => 421,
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
      'usesRequestQueryString' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'name' => 'usesRequestQueryString',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 31,
            'endLine' => 31,
            'startTokenPos' => 123,
            'startFilePos' => 1100,
            'endTokenPos' => 123,
            'endFilePos' => 1103,
          ),
        ),
        'docComment' => '/**
 * Determine whether resources respect inclusions and fields from the request.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 31,
        'endLine' => 31,
        'startColumn' => 5,
        'endColumn' => 50,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'includesPreviouslyLoadedRelationships' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'name' => 'includesPreviouslyLoadedRelationships',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 36,
            'startTokenPos' => 136,
            'startFilePos' => 1279,
            'endTokenPos' => 136,
            'endFilePos' => 1283,
          ),
        ),
        'docComment' => '/**
 * Determine whether included relationship for the resource from eager loaded relationship.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 66,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'loadedRelationshipsMap' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'name' => 'loadedRelationshipsMap',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * Cached loaded relationships map.
 *
 * @var array<int, array{0: \\Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource, 1: string, 2: string, 3: bool}>|null
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 43,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 35,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'loadedRelationshipIdentifiers' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'name' => 'loadedRelationshipIdentifiers',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 48,
            'endLine' => 48,
            'startTokenPos' => 156,
            'startFilePos' => 1625,
            'endTokenPos' => 157,
            'endFilePos' => 1626,
          ),
        ),
        'docComment' => '/**
 * Cached loaded relationships identifiers.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 48,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 56,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxRelationshipDepth' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'name' => 'maxRelationshipDepth',
        'modifiers' => 17,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '5',
          'attributes' => 
          array (
            'startLine' => 53,
            'endLine' => 53,
            'startTokenPos' => 172,
            'startFilePos' => 1731,
            'endTokenPos' => 172,
            'endFilePos' => 1731,
          ),
        ),
        'docComment' => '/**
 * The maximum relationship depth.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 48,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      'maxRelationshipDepth' => 
      array (
        'name' => 'maxRelationshipDepth',
        'parameters' => 
        array (
          'depth' => 
          array (
            'name' => 'depth',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 60,
            'endLine' => 60,
            'startColumn' => 49,
            'endColumn' => 58,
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
        'docComment' => '/**
 * Specify the maximum relationship depth.
 *
 * @param  non-negative-int  $depth
 */',
        'startLine' => 60,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceObject' => 
      array (
        'name' => 'resolveResourceObject',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 68,
            'endLine' => 68,
            'startColumn' => 46,
            'endColumn' => 68,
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
 * Resolves `data` for the resource.
 */',
        'startLine' => 68,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceIdentifier' => 
      array (
        'name' => 'resolveResourceIdentifier',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 91,
            'endLine' => 91,
            'startColumn' => 47,
            'endColumn' => 69,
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
 * Resolve the resource\'s identifier.
 *
 * @return string
 *
 * @throws ResourceIdentificationException
 */',
        'startLine' => 91,
        'endLine' => 102,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceType' => 
      array (
        'name' => 'resolveResourceType',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 109,
            'endLine' => 109,
            'startColumn' => 41,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Resolve the resource\'s type.
 *
 * @throws ResourceIdentificationException
 */',
        'startLine' => 109,
        'endLine' => 130,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceAttributes' => 
      array (
        'name' => 'resolveResourceAttributes',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 137,
            'endLine' => 137,
            'startColumn' => 50,
            'endColumn' => 72,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'resourceType' => 
          array (
            'name' => 'resourceType',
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
            'startLine' => 137,
            'endLine' => 137,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Resolve the resource\'s attributes.
 *
 * @throws \\RuntimeException
 */',
        'startLine' => 137,
        'endLine' => 158,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceRelationshipIdentifiers' => 
      array (
        'name' => 'resolveResourceRelationshipIdentifiers',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 167,
            'endLine' => 167,
            'startColumn' => 63,
            'endColumn' => 85,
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
 * Resolves `relationships` for the resource\'s data object.
 *
 * @return array
 *
 * @throws \\RuntimeException
 */',
        'startLine' => 167,
        'endLine' => 181,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'compileResourceRelationships' => 
      array (
        'name' => 'compileResourceRelationships',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 186,
            'endLine' => 186,
            'startColumn' => 53,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Compile resource relationships.
 */',
        'startLine' => 186,
        'endLine' => 226,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => true,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'compileResourceRelationshipUsingResolver' => 
      array (
        'name' => 'compileResourceRelationshipUsingResolver',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 232,
            'endLine' => 232,
            'startColumn' => 9,
            'endColumn' => 31,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'resource' => 
          array (
            'name' => 'resource',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 233,
            'endLine' => 233,
            'startColumn' => 9,
            'endColumn' => 23,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'relationResolver' => 
          array (
            'name' => 'relationResolver',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\RelationResolver',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 234,
            'endLine' => 234,
            'startColumn' => 9,
            'endColumn' => 42,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'relatedModels' => 
          array (
            'name' => 'relatedModels',
            'default' => NULL,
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
                      'name' => 'Illuminate\\Support\\Collection',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'Illuminate\\Database\\Eloquent\\Model',
                      'isIdentifier' => false,
                    ),
                  ),
                  2 => 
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
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 235,
            'endLine' => 235,
            'startColumn' => 9,
            'endColumn' => 44,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Generator',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Compile resource relations.
 */',
        'startLine' => 231,
        'endLine' => 300,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => true,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveIncludedResourceObjects' => 
      array (
        'name' => 'resolveIncludedResourceObjects',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 305,
            'endLine' => 305,
            'startColumn' => 52,
            'endColumn' => 74,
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
            'name' => 'Illuminate\\Support\\Collection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Resolves `included` for the resource.
 */',
        'startLine' => 305,
        'endLine' => 366,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceLinks' => 
      array (
        'name' => 'resolveResourceLinks',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 373,
            'endLine' => 373,
            'startColumn' => 45,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Resolve the links for the resource.
 *
 * @return array<string, mixed>
 */',
        'startLine' => 373,
        'endLine' => 376,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'resolveResourceMetaInformation' => 
      array (
        'name' => 'resolveResourceMetaInformation',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 383,
            'endLine' => 383,
            'startColumn' => 55,
            'endColumn' => 77,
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
 * Resolve the meta information for the resource.
 *
 * @return array<string, mixed>
 */',
        'startLine' => 383,
        'endLine' => 386,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'respectFieldsAndIncludesInQueryString' => 
      array (
        'name' => 'respectFieldsAndIncludesInQueryString',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 393,
                'endLine' => 393,
                'startTokenPos' => 2423,
                'startFilePos' => 13764,
                'endTokenPos' => 2423,
                'endFilePos' => 13767,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 393,
            'endLine' => 393,
            'startColumn' => 59,
            'endColumn' => 76,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Indicate that relationship loading should respect the request\'s "includes" query string.
 *
 * @return $this
 */',
        'startLine' => 393,
        'endLine' => 398,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'ignoreFieldsAndIncludesInQueryString' => 
      array (
        'name' => 'ignoreFieldsAndIncludesInQueryString',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Indicate that relationship loading should not rely on the request\'s "includes" query string.
 *
 * @return $this
 */',
        'startLine' => 405,
        'endLine' => 408,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'aliasName' => NULL,
      ),
      'includePreviouslyLoadedRelationships' => 
      array (
        'name' => 'includePreviouslyLoadedRelationships',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Determine relationship should include loaded relationships.
 *
 * @return $this
 */',
        'startLine' => 415,
        'endLine' => 420,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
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