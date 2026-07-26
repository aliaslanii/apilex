<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/OperationExtensions/RulesExtractor/GeneratesParametersFromRules.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\OperationExtensions\RulesExtractor\GeneratesParametersFromRules
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-532b8bfcc649c7221047d2de4f360efce61e954e139965d211a7ed0b8287cda9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor\\GeneratesParametersFromRules',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/OperationExtensions/RulesExtractor/GeneratesParametersFromRules.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor',
    'name' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor\\GeneratesParametersFromRules',
    'shortName' => 'GeneratesParametersFromRules',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 10,
    'endLine' => 21,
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
    ),
    'immediateMethods' => 
    array (
      'makeParameters' => 
      array (
        'name' => 'makeParameters',
        'parameters' => 
        array (
          'rules' => 
          array (
            'name' => 'rules',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 17,
            'endLine' => 17,
            'startColumn' => 37,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'typeTransformer' => 
          array (
            'name' => 'typeTransformer',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\TypeTransformer',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 17,
            'endLine' => 17,
            'startColumn' => 45,
            'endColumn' => 76,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'rulesDocsRetriever' => 
          array (
            'name' => 'rulesDocsRetriever',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 17,
                'endLine' => 17,
                'startTokenPos' => 57,
                'startFilePos' => 642,
                'endTokenPos' => 58,
                'endFilePos' => 643,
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
                      'name' => 'array',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\ParameterExtractor\\RulesDocumentationRetriever',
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
            'startLine' => 17,
            'endLine' => 17,
            'startColumn' => 79,
            'endColumn' => 136,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'in' => 
          array (
            'name' => 'in',
            'default' => 
            array (
              'code' => '\'query\'',
              'attributes' => 
              array (
                'startLine' => 17,
                'endLine' => 17,
                'startTokenPos' => 67,
                'startFilePos' => 659,
                'endTokenPos' => 67,
                'endFilePos' => 665,
              ),
            ),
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
            'startLine' => 17,
            'endLine' => 17,
            'startColumn' => 139,
            'endColumn' => 158,
            'parameterIndex' => 3,
            'isOptional' => true,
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
 * @param  array<string, RuleSet>  $rules
 * @param  Node[]|RulesDocumentationRetriever  $rulesDocsRetriever
 * @return Parameter[]
 */',
        'startLine' => 17,
        'endLine' => 20,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor\\GeneratesParametersFromRules',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor\\GeneratesParametersFromRules',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\OperationExtensions\\RulesExtractor\\GeneratesParametersFromRules',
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