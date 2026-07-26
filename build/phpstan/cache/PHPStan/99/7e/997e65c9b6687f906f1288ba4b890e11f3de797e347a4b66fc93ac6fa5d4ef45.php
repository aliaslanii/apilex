<?php declare(strict_types = 1);

// osfsl-/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/JsonApi/JsonApiResource.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Illuminate\Http\Resources\JsonApi\JsonApiResource
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-b517532b2da9ae9cc32798e3f39a8b63840877a40c694dfb2def5a979272c783-8.4.23-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/JsonApi/JsonApiResource.php',
      ),
    ),
    'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
    'name' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
    'shortName' => 'JsonApiResource',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 11,
    'endLine' => 255,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Http\\Resources\\Json\\JsonResource',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiElements',
      1 => 'Illuminate\\Http\\Resources\\JsonApi\\Concerns\\ResolvesJsonApiRequest',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'wrap' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'name' => 'wrap',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'data\'',
          'attributes' => 
          array (
            'startLine' => 21,
            'endLine' => 21,
            'startTokenPos' => 60,
            'startFilePos' => 474,
            'endTokenPos' => 60,
            'endFilePos' => 479,
          ),
        ),
        'docComment' => '/**
 * The "data" wrapper that should be applied.
 *
 * @var string|null
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 21,
        'endLine' => 21,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'jsonApiInformation' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'name' => 'jsonApiInformation',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 28,
            'startTokenPos' => 73,
            'startFilePos' => 672,
            'endTokenPos' => 74,
            'endFilePos' => 673,
          ),
        ),
        'docComment' => '/**
 * The resource\'s "version" for JSON:API.
 *
 * @var array{version?: string, ext?: array, profile?: array, meta?: array}
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'jsonApiLinks' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'name' => 'jsonApiLinks',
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
            'startLine' => 33,
            'endLine' => 33,
            'startTokenPos' => 87,
            'startFilePos' => 773,
            'endTokenPos' => 88,
            'endFilePos' => 774,
          ),
        ),
        'docComment' => '/**
 * The resource\'s "links" for JSON:API.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 33,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'jsonApiMeta' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'name' => 'jsonApiMeta',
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
            'startLine' => 38,
            'endLine' => 38,
            'startTokenPos' => 101,
            'startFilePos' => 872,
            'endTokenPos' => 102,
            'endFilePos' => 873,
          ),
        ),
        'docComment' => '/**
 * The resource\'s "meta" for JSON:API.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 38,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 38,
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
      'configure' => 
      array (
        'name' => 'configure',
        'parameters' => 
        array (
          'version' => 
          array (
            'name' => 'version',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 45,
                'endLine' => 45,
                'startTokenPos' => 122,
                'startFilePos' => 1025,
                'endTokenPos' => 122,
                'endFilePos' => 1028,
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
                      'name' => 'string',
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
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 45,
            'endLine' => 45,
            'startColumn' => 38,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'ext' => 
          array (
            'name' => 'ext',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 45,
                'endLine' => 45,
                'startTokenPos' => 131,
                'startFilePos' => 1044,
                'endTokenPos' => 132,
                'endFilePos' => 1045,
              ),
            ),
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
            'startLine' => 45,
            'endLine' => 45,
            'startColumn' => 63,
            'endColumn' => 77,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'profile' => 
          array (
            'name' => 'profile',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 45,
                'endLine' => 45,
                'startTokenPos' => 141,
                'startFilePos' => 1065,
                'endTokenPos' => 142,
                'endFilePos' => 1066,
              ),
            ),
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
            'startLine' => 45,
            'endLine' => 45,
            'startColumn' => 80,
            'endColumn' => 98,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'meta' => 
          array (
            'name' => 'meta',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 45,
                'endLine' => 45,
                'startTokenPos' => 151,
                'startFilePos' => 1083,
                'endTokenPos' => 152,
                'endFilePos' => 1084,
              ),
            ),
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
            'startLine' => 45,
            'endLine' => 45,
            'startColumn' => 101,
            'endColumn' => 116,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Set the JSON:API version for the request.
 *
 * @return void
 */',
        'startLine' => 45,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toId' => 
      array (
        'name' => 'toId',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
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
            'startColumn' => 26,
            'endColumn' => 41,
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
 * Get the resource\'s ID.
 *
 * @return string|null
 */',
        'startLine' => 60,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toType' => 
      array (
        'name' => 'toType',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 70,
            'endLine' => 70,
            'startColumn' => 28,
            'endColumn' => 43,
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
 * Get the resource\'s type.
 *
 * @return string|null
 */',
        'startLine' => 70,
        'endLine' => 73,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toAttributes' => 
      array (
        'name' => 'toAttributes',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 82,
            'endLine' => 82,
            'startColumn' => 34,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Transform the resource into an array.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return \\Illuminate\\Contracts\\Support\\Arrayable|\\JsonSerializable|array
 */',
        'startLine' => 81,
        'endLine' => 89,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toRelationships' => 
      array (
        'name' => 'toRelationships',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 97,
            'endLine' => 97,
            'startColumn' => 37,
            'endColumn' => 52,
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
 * Get the resource\'s relationships.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return \\Illuminate\\Contracts\\Support\\Arrayable|array
 */',
        'startLine' => 97,
        'endLine' => 104,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toLinks' => 
      array (
        'name' => 'toLinks',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 111,
            'endLine' => 111,
            'startColumn' => 29,
            'endColumn' => 44,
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
 * Get the resource\'s links.
 *
 * @return array
 */',
        'startLine' => 111,
        'endLine' => 114,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toMeta' => 
      array (
        'name' => 'toMeta',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 121,
            'endLine' => 121,
            'startColumn' => 28,
            'endColumn' => 43,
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
 * Get the resource\'s meta information.
 *
 * @return array
 */',
        'startLine' => 121,
        'endLine' => 124,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'with' => 
      array (
        'name' => 'with',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 133,
            'endLine' => 133,
            'startColumn' => 26,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Get any additional data that should be returned with the resource array.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return array
 */',
        'startLine' => 132,
        'endLine' => 145,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'resolve' => 
      array (
        'name' => 'resolve',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 154,
                'endLine' => 154,
                'startTokenPos' => 517,
                'startFilePos' => 3612,
                'endTokenPos' => 517,
                'endFilePos' => 3615,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 154,
            'endLine' => 154,
            'startColumn' => 29,
            'endColumn' => 43,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Resolve the resource to an array.
 *
 * @param  \\Illuminate\\Http\\Request|null  $request
 * @return array
 */',
        'startLine' => 153,
        'endLine' => 159,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'resolveResourceData' => 
      array (
        'name' => 'resolveResourceData',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 168,
            'endLine' => 168,
            'startColumn' => 41,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Resolve the resource data to an array.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return array
 */',
        'startLine' => 167,
        'endLine' => 171,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'withResponse' => 
      array (
        'name' => 'withResponse',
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
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 177,
            'endLine' => 177,
            'startColumn' => 34,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'response' => 
          array (
            'name' => 'response',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\JsonResponse',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 177,
            'endLine' => 177,
            'startColumn' => 52,
            'endColumn' => 73,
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
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Customize the outgoing response for the resource.
 */',
        'startLine' => 176,
        'endLine' => 180,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'toResponse' => 
      array (
        'name' => 'toResponse',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 189,
            'endLine' => 189,
            'startColumn' => 32,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Create an HTTP response that represents the object.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return \\Illuminate\\Http\\JsonResponse
 */',
        'startLine' => 188,
        'endLine' => 192,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'resolveRequestFromContainer' => 
      array (
        'name' => 'resolveRequestFromContainer',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Resolve the HTTP request instance from container.
 *
 * @return \\Illuminate\\Http\\Resources\\JsonApi\\JsonApiRequest
 */',
        'startLine' => 199,
        'endLine' => 203,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'newCollection' => 
      array (
        'name' => 'newCollection',
        'parameters' => 
        array (
          'resource' => 
          array (
            'name' => 'resource',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 212,
            'endLine' => 212,
            'startColumn' => 45,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Create a new resource collection instance.
 *
 * @param  mixed  $resource
 * @return \\Illuminate\\Http\\Resources\\JsonApi\\AnonymousResourceCollection
 */',
        'startLine' => 211,
        'endLine' => 215,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'wrap' => 
      array (
        'name' => 'wrap',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 226,
            'endLine' => 226,
            'startColumn' => 33,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Set the string that should wrap the outer-most resource array.
 *
 * @param  string  $value
 * @return never
 *
 * @throws \\RuntimeException
 */',
        'startLine' => 225,
        'endLine' => 229,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'withoutWrapping' => 
      array (
        'name' => 'withoutWrapping',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Disable wrapping of the outer-most resource array.
 *
 * @return never
 */',
        'startLine' => 236,
        'endLine' => 240,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'aliasName' => NULL,
      ),
      'flushState' => 
      array (
        'name' => 'flushState',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'Override',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Flush the resource\'s global state.
 *
 * @return void
 */',
        'startLine' => 247,
        'endLine' => 254,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Illuminate\\Http\\Resources\\JsonApi',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
        'currentClassName' => 'Illuminate\\Http\\Resources\\JsonApi\\JsonApiResource',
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