<?php declare(strict_types = 1);

// osfsl-/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/Json/ResourceResponse.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Illuminate\Http\Resources\Json\ResourceResponse
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-4404fc1c5108916fefd91ba8134740a72d02fe23181f5222fbfdfd829284e032-8.4.23-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/Json/ResourceResponse.php',
      ),
    ),
    'namespace' => 'Illuminate\\Http\\Resources\\Json',
    'name' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
    'shortName' => 'ResourceResponse',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 9,
    'endLine' => 125,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'Illuminate\\Contracts\\Support\\Responsable',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'resource' => 
      array (
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'name' => 'resource',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * The underlying resource.
 *
 * @var mixed
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 16,
        'endLine' => 16,
        'startColumn' => 5,
        'endColumn' => 21,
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
      '__construct' => 
      array (
        'name' => '__construct',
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
            'startLine' => 23,
            'endLine' => 23,
            'startColumn' => 33,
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
 * Create a new resource response.
 *
 * @param  mixed  $resource
 */',
        'startLine' => 23,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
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
            'startLine' => 34,
            'endLine' => 34,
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
        ),
        'docComment' => '/**
 * Create an HTTP response that represents the object.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return \\Illuminate\\Http\\JsonResponse
 */',
        'startLine' => 34,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'aliasName' => NULL,
      ),
      'wrap' => 
      array (
        'name' => 'wrap',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 60,
            'endLine' => 60,
            'startColumn' => 29,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'with' => 
          array (
            'name' => 'with',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 60,
                'endLine' => 60,
                'startTokenPos' => 204,
                'startFilePos' => 1489,
                'endTokenPos' => 205,
                'endFilePos' => 1490,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 60,
            'endLine' => 60,
            'startColumn' => 36,
            'endColumn' => 45,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'additional' => 
          array (
            'name' => 'additional',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 60,
                'endLine' => 60,
                'startTokenPos' => 212,
                'startFilePos' => 1507,
                'endTokenPos' => 213,
                'endFilePos' => 1508,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 60,
            'endLine' => 60,
            'startColumn' => 48,
            'endColumn' => 63,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Wrap the given data if necessary.
 *
 * @param  \\Illuminate\\Support\\Collection|array  $data
 * @param  array  $with
 * @param  array  $additional
 * @return array
 */',
        'startLine' => 60,
        'endLine' => 73,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'aliasName' => NULL,
      ),
      'haveDefaultWrapperAndDataIsUnwrapped' => 
      array (
        'name' => 'haveDefaultWrapperAndDataIsUnwrapped',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 81,
            'endLine' => 81,
            'startColumn' => 61,
            'endColumn' => 65,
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
 * Determine if we have a default wrapper and the given data is unwrapped.
 *
 * @param  array  $data
 * @return bool
 */',
        'startLine' => 81,
        'endLine' => 88,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'aliasName' => NULL,
      ),
      'haveAdditionalInformationAndDataIsUnwrapped' => 
      array (
        'name' => 'haveAdditionalInformationAndDataIsUnwrapped',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 98,
            'endLine' => 98,
            'startColumn' => 68,
            'endColumn' => 72,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'with' => 
          array (
            'name' => 'with',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 98,
            'endLine' => 98,
            'startColumn' => 75,
            'endColumn' => 79,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'additional' => 
          array (
            'name' => 'additional',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 98,
            'endLine' => 98,
            'startColumn' => 82,
            'endColumn' => 92,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Determine if "with" data has been added and our data is unwrapped.
 *
 * @param  array  $data
 * @param  array  $with
 * @param  array  $additional
 * @return bool
 */',
        'startLine' => 98,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'aliasName' => NULL,
      ),
      'wrapper' => 
      array (
        'name' => 'wrapper',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Get the default data wrapper for the resource.
 *
 * @return string
 */',
        'startLine' => 110,
        'endLine' => 113,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'aliasName' => NULL,
      ),
      'calculateStatus' => 
      array (
        'name' => 'calculateStatus',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Calculate the appropriate status code for the response.
 *
 * @return int
 */',
        'startLine' => 120,
        'endLine' => 124,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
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