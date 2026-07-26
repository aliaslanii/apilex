<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/TypeToSchemaExtensions/BinaryFileResponseToSchema.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\TypeToSchemaExtensions\BinaryFileResponseToSchema
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-6675183d20b0e9e72d3300861c6133987e3a15a2951945849b77136a6356e7fb',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/TypeToSchemaExtensions/BinaryFileResponseToSchema.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
    'name' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
    'shortName' => 'BinaryFileResponseToSchema',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 148,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'AliAslani\\Scramble\\Extensions\\TypeToSchemaExtension',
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
      'nonBinaryMimeTypes' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'name' => 'nonBinaryMimeTypes',
        'modifiers' => 17,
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
          'code' => '[
    // Plain text formats
    \'text/plain\',
    \'text/html\',
    \'text/css\',
    \'text/csv\',
    \'text/xml\',
    \'text/javascript\',
    // JSON and JavaScript formats
    \'application/json\',
    \'application/javascript\',
    \'application/ecmascript\',
    // XML and related formats
    \'application/xml\',
    \'application/xhtml+xml\',
    // Form data
    \'application/x-www-form-urlencoded\',
    // Web fonts and SVG
    \'image/svg+xml\',
    \'application/font-woff\',
    \'application/font-woff2\',
    // Other textual formats
    \'application/graphql\',
    \'application/ld+json\',
    \'application/manifest+json\',
]',
          'attributes' => 
          array (
            'startLine' => 23,
            'endLine' => 53,
            'startTokenPos' => 103,
            'startFilePos' => 942,
            'endTokenPos' => 171,
            'endFilePos' => 1662,
          ),
        ),
        'docComment' => '/** @var string[] */',
        'attributes' => 
        array (
        ),
        'startLine' => 23,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 6,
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
      'shouldHandle' => 
      array (
        'name' => 'shouldHandle',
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
            'startLine' => 55,
            'endLine' => 55,
            'startColumn' => 34,
            'endColumn' => 43,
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
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'aliasName' => NULL,
      ),
      'toResponse' => 
      array (
        'name' => 'toResponse',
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
            'startLine' => 65,
            'endLine' => 65,
            'startColumn' => 32,
            'endColumn' => 41,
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
                  'name' => 'AliAslani\\Scramble\\Support\\Generator\\Response',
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
        'docComment' => '/**
 * @param  Generic  $type
 */',
        'startLine' => 65,
        'endLine' => 77,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'aliasName' => NULL,
      ),
      'makeHeaders' => 
      array (
        'name' => 'makeHeaders',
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
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Generic',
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
            'endColumn' => 46,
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
 * @return array<string, Header>
 */',
        'startLine' => 82,
        'endLine' => 95,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'aliasName' => NULL,
      ),
      'getStatus' => 
      array (
        'name' => 'getStatus',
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
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Generic',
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
            'startColumn' => 32,
            'endColumn' => 44,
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
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 97,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'aliasName' => NULL,
      ),
      'getContentType' => 
      array (
        'name' => 'getContentType',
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
                'name' => 'AliAslani\\Scramble\\Support\\Type\\Generic',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 108,
            'endLine' => 108,
            'startColumn' => 37,
            'endColumn' => 49,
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
        'docComment' => NULL,
        'startLine' => 108,
        'endLine' => 117,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'aliasName' => NULL,
      ),
      'guessMimeTypeFromHeaders' => 
      array (
        'name' => 'guessMimeTypeFromHeaders',
        'parameters' => 
        array (
          'headersType' => 
          array (
            'name' => 'headersType',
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
            'startLine' => 119,
            'endLine' => 119,
            'startColumn' => 47,
            'endColumn' => 63,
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
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 119,
        'endLine' => 136,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'aliasName' => NULL,
      ),
      'buildType' => 
      array (
        'name' => 'buildType',
        'parameters' => 
        array (
          'contentType' => 
          array (
            'name' => 'contentType',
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
            'startLine' => 138,
            'endLine' => 138,
            'startColumn' => 32,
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
            'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 138,
        'endLine' => 147,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\TypeToSchemaExtensions\\BinaryFileResponseToSchema',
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