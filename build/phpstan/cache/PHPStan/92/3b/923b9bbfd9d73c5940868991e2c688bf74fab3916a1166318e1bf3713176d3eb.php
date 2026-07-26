<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/PhpDoc/ResolveFqnPhpDocTypeVisitor.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\PhpDoc\ResolveFqnPhpDocTypeVisitor
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-371d6e6529e3df747720fd833391c9b7623812ad76bd44aa6c626511f86cdd99',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'filename' => '/Users/aliaslani/Developer/apilex/src/PhpDoc/ResolveFqnPhpDocTypeVisitor.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\PhpDoc',
    'name' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
    'shortName' => 'ResolveFqnPhpDocTypeVisitor',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 10,
    'endLine' => 25,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'AliAslani\\Scramble\\PhpDoc\\AbstractPhpDocTypeVisitor',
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
      'nameResolver' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'implementingClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'name' => 'nameResolver',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Infer\\Services\\FileNameResolver',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 12,
        'endLine' => 12,
        'startColumn' => 5,
        'endColumn' => 43,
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
          'nameResolver' => 
          array (
            'name' => 'nameResolver',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Infer\\Services\\FileNameResolver',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 14,
            'endLine' => 14,
            'startColumn' => 33,
            'endColumn' => 62,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 14,
        'endLine' => 17,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\PhpDoc',
        'declaringClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'implementingClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'currentClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'aliasName' => NULL,
      ),
      'enter' => 
      array (
        'name' => 'enter',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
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
                      'name' => 'PHPStan\\PhpDocParser\\Ast\\Type\\TypeNode',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'PHPStan\\PhpDocParser\\Ast\\Node',
                      'isIdentifier' => false,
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
            'startLine' => 19,
            'endLine' => 19,
            'startColumn' => 27,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 19,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\PhpDoc',
        'declaringClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'implementingClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
        'currentClassName' => 'AliAslani\\Scramble\\PhpDoc\\ResolveFqnPhpDocTypeVisitor',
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