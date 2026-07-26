<?php declare(strict_types = 1);

// osfsl-/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/Json/PaginatedResourceResponse.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Illuminate\Http\Resources\Json\PaginatedResourceResponse
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-3da27aa1eeb1a854235846e840710eb1e67cc19ba23c83086f94863ec0f0b76c-8.4.23-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Http/Resources/Json/PaginatedResourceResponse.php',
      ),
    ),
    'namespace' => 'Illuminate\\Http\\Resources\\Json',
    'name' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
    'shortName' => 'PaginatedResourceResponse',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 7,
    'endLine' => 99,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Http\\Resources\\Json\\ResourceResponse',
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
            'startLine' => 15,
            'endLine' => 15,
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
        'startLine' => 15,
        'endLine' => 42,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'aliasName' => NULL,
      ),
      'paginationInformation' => 
      array (
        'name' => 'paginationInformation',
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
            'startLine' => 50,
            'endLine' => 50,
            'startColumn' => 46,
            'endColumn' => 53,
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
 * Add the pagination information to the response.
 *
 * @param  \\Illuminate\\Http\\Request  $request
 * @return array
 */',
        'startLine' => 50,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'aliasName' => NULL,
      ),
      'paginationLinks' => 
      array (
        'name' => 'paginationLinks',
        'parameters' => 
        array (
          'paginated' => 
          array (
            'name' => 'paginated',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 73,
            'endLine' => 73,
            'startColumn' => 40,
            'endColumn' => 49,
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
 * Get the pagination links for the response.
 *
 * @param  array  $paginated
 * @return array
 */',
        'startLine' => 73,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'aliasName' => NULL,
      ),
      'meta' => 
      array (
        'name' => 'meta',
        'parameters' => 
        array (
          'paginated' => 
          array (
            'name' => 'paginated',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 89,
            'endLine' => 89,
            'startColumn' => 29,
            'endColumn' => 38,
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
 * Gather the metadata for the response.
 *
 * @param  array  $paginated
 * @return array
 */',
        'startLine' => 89,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Illuminate\\Http\\Resources\\Json',
        'declaringClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'implementingClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
        'currentClassName' => 'Illuminate\\Http\\Resources\\Json\\PaginatedResourceResponse',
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