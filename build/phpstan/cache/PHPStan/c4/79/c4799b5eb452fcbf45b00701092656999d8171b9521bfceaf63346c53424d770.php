<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/SecurityDocumentation/MiddlewareAuthSecurityStrategy.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\SecurityDocumentation\MiddlewareAuthSecurityStrategy
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-2216029d179e749630fdb9f44bcaea3081b89239f46132d0ad6b5f78a434c211',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'filename' => '/Users/aliaslani/Developer/apilex/src/SecurityDocumentation/MiddlewareAuthSecurityStrategy.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\SecurityDocumentation',
    'name' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
    'shortName' => 'MiddlewareAuthSecurityStrategy',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 16,
    'endLine' => 60,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'AliAslani\\Scramble\\Contracts\\SecurityDocumentationStrategy',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'scheme' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'implementingClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'name' => 'scheme',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Support\\Generator\\SecurityScheme',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 18,
        'endLine' => 18,
        'startColumn' => 5,
        'endColumn' => 35,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'middleware' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'implementingClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'name' => 'middleware',
        'modifiers' => 4,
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
          'code' => '[\'auth\', \'auth:*\']',
          'attributes' => 
          array (
            'startLine' => 24,
            'endLine' => 24,
            'startTokenPos' => 91,
            'startFilePos' => 794,
            'endTokenPos' => 96,
            'endFilePos' => 811,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 9,
        'endColumn' => 54,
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
          'middleware' => 
          array (
            'name' => 'middleware',
            'default' => 
            array (
              'code' => '[\'auth\', \'auth:*\']',
              'attributes' => 
              array (
                'startLine' => 24,
                'endLine' => 24,
                'startTokenPos' => 91,
                'startFilePos' => 794,
                'endTokenPos' => 96,
                'endFilePos' => 811,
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
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 24,
            'endLine' => 24,
            'startColumn' => 9,
            'endColumn' => 54,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'scheme' => 
          array (
            'name' => 'scheme',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 25,
                'endLine' => 25,
                'startTokenPos' => 106,
                'startFilePos' => 848,
                'endTokenPos' => 106,
                'endFilePos' => 851,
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
                      'name' => 'AliAslani\\Scramble\\Support\\Generator\\SecurityScheme',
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 25,
            'endLine' => 25,
            'startColumn' => 9,
            'endColumn' => 38,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  list<string>  $middleware
 */',
        'startLine' => 23,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\SecurityDocumentation',
        'declaringClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'implementingClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'currentClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'aliasName' => NULL,
      ),
      'configure' => 
      array (
        'name' => 'configure',
        'parameters' => 
        array (
          'context' => 
          array (
            'name' => 'context',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Configuration\\SecurityDocumentationContext',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 30,
            'endLine' => 30,
            'startColumn' => 31,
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
            'name' => 'AliAslani\\Scramble\\GeneratorConfig',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 30,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\SecurityDocumentation',
        'declaringClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'implementingClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'currentClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'aliasName' => NULL,
      ),
      'routeHasMiddleware' => 
      array (
        'name' => 'routeHasMiddleware',
        'parameters' => 
        array (
          'route' => 
          array (
            'name' => 'route',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Routing\\Route',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 55,
            'endLine' => 55,
            'startColumn' => 41,
            'endColumn' => 52,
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
        'startLine' => 55,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\SecurityDocumentation',
        'declaringClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'implementingClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
        'currentClassName' => 'AliAslani\\Scramble\\SecurityDocumentation\\MiddlewareAuthSecurityStrategy',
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