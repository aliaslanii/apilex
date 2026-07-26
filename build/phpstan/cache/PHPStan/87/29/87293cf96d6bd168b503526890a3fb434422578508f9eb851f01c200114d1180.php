<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Infer/Extensions/IndexBuildingBroker.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Infer\Extensions\IndexBuildingBroker
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-46d3b5a04a21e7917fecd78ca6a34e33e3c5ea30a0bc87cb548fb40f798937b2',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Infer/Extensions/IndexBuildingBroker.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Infer\\Extensions',
    'name' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
    'shortName' => 'IndexBuildingBroker',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 8,
    'endLine' => 39,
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
      'indexBuilders' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'implementingClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'name' => 'indexBuilders',
        'modifiers' => 2177,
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
            'startLine' => 11,
            'endLine' => 11,
            'startTokenPos' => 40,
            'startFilePos' => 273,
            'endTokenPos' => 41,
            'endFilePos' => 274,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 11,
        'endLine' => 11,
        'startColumn' => 9,
        'endColumn' => 49,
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
          'indexBuilders' => 
          array (
            'name' => 'indexBuilders',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 11,
                'endLine' => 11,
                'startTokenPos' => 40,
                'startFilePos' => 273,
                'endTokenPos' => 41,
                'endFilePos' => 274,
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
            'startLine' => 11,
            'endLine' => 11,
            'startColumn' => 9,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 10,
        'endLine' => 12,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Infer\\Extensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'implementingClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'currentClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'aliasName' => NULL,
      ),
      'getIndex' => 
      array (
        'name' => 'getIndex',
        'parameters' => 
        array (
          'builderClassName' => 
          array (
            'name' => 'builderClassName',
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
            'startLine' => 20,
            'endLine' => 20,
            'startColumn' => 30,
            'endColumn' => 53,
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
            'name' => 'AliAslani\\Scramble\\Support\\IndexBuilders\\Bag',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @template T of array<string, mixed>
 *
 * @param  class-string<IndexBuilder<T>>  $builderClassName
 * @return Bag<T>
 */',
        'startLine' => 20,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Infer\\Extensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'implementingClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'currentClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'aliasName' => NULL,
      ),
      'handleEvent' => 
      array (
        'name' => 'handleEvent',
        'parameters' => 
        array (
          'event' => 
          array (
            'name' => 'event',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 31,
            'endLine' => 31,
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
        ),
        'docComment' => NULL,
        'startLine' => 31,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Infer\\Extensions',
        'declaringClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'implementingClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
        'currentClassName' => 'AliAslani\\Scramble\\Infer\\Extensions\\IndexBuildingBroker',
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