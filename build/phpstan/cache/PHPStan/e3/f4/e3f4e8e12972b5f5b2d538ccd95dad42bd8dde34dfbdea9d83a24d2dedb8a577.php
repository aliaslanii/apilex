<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/InferExtensions/PaginateMethodsReturnTypeExtension.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\InferExtensions\PaginateMethodsReturnTypeExtension
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-3a3433a5cf02bd0af140f0274a3f317ec3e23e9cc9a88238c6f6bcb8357565e2',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/InferExtensions/PaginateMethodsReturnTypeExtension.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
    'name' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
    'shortName' => 'PaginateMethodsReturnTypeExtension',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 25,
    'endLine' => 111,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'AliAslani\\Scramble\\Infer\\Extensions\\AnyMethodReturnTypeExtension',
      1 => 'AliAslani\\Scramble\\Infer\\Extensions\\StaticMethodReturnTypeExtension',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'PAGINATE_METHODS' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'name' => 'PAGINATE_METHODS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'paginate\', \'simplePaginate\', \'cursorPaginate\', \'fastPaginate\', \'simpleFastPaginate\']',
          'attributes' => 
          array (
            'startLine' => 27,
            'endLine' => 33,
            'startTokenPos' => 133,
            'startFilePos' => 1230,
            'endTokenPos' => 150,
            'endFilePos' => 1362,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 27,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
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
            'startLine' => 35,
            'endLine' => 35,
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
        'startLine' => 35,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'aliasName' => NULL,
      ),
      'getStaticMethodReturnType' => 
      array (
        'name' => 'getStaticMethodReturnType',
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
                'name' => 'AliAslani\\Scramble\\Infer\\Extensions\\Event\\StaticMethodCallEvent',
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
            'startColumn' => 47,
            'endColumn' => 74,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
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
                  'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
                  'isIdentifier' => false,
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
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 40,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'aliasName' => NULL,
      ),
      'normalizeCalleeQueryBuilder' => 
      array (
        'name' => 'normalizeCalleeQueryBuilder',
        'parameters' => 
        array (
          'model' => 
          array (
            'name' => 'model',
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
            'startLine' => 52,
            'endLine' => 52,
            'startColumn' => 50,
            'endColumn' => 62,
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
        'startLine' => 52,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'aliasName' => NULL,
      ),
      'getMethodReturnType' => 
      array (
        'name' => 'getMethodReturnType',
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
                'name' => 'AliAslani\\Scramble\\Infer\\Extensions\\Event\\AnyMethodCallEvent',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 59,
            'endLine' => 59,
            'startColumn' => 41,
            'endColumn' => 65,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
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
                  'name' => 'AliAslani\\Scramble\\Support\\Type\\Type',
                  'isIdentifier' => false,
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
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 59,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'aliasName' => NULL,
      ),
      'getPaginatorType' => 
      array (
        'name' => 'getPaginatorType',
        'parameters' => 
        array (
          'callee' => 
          array (
            'name' => 'callee',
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
            'startLine' => 76,
            'endLine' => 76,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 76,
            'endLine' => 76,
            'startColumn' => 53,
            'endColumn' => 64,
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
            'name' => 'AliAslani\\Scramble\\Support\\Type\\Generic',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 76,
        'endLine' => 89,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'aliasName' => NULL,
      ),
      'isQueryLike' => 
      array (
        'name' => 'isQueryLike',
        'parameters' => 
        array (
          'instance' => 
          array (
            'name' => 'instance',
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
            'startLine' => 91,
            'endLine' => 91,
            'startColumn' => 34,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 91,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'aliasName' => NULL,
      ),
      'isQueryLikeClass' => 
      array (
        'name' => 'isQueryLikeClass',
        'parameters' => 
        array (
          'class' => 
          array (
            'name' => 'class',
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
            'startLine' => 100,
            'endLine' => 100,
            'startColumn' => 39,
            'endColumn' => 51,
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
        'startLine' => 100,
        'endLine' => 110,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\InferExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\InferExtensions\\PaginateMethodsReturnTypeExtension',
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