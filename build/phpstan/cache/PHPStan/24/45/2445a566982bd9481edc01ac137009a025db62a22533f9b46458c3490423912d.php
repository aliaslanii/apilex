<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Foundation/helpers.php-PHPStan\BetterReflection\Reflection\ReflectionFunction-rescue
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-84a94be4f68fd0f749a87f05a7cb1b78ddc07c7d2121b56c6f05ff6ef80d34c6',
   'data' => 
  array (
    'name' => 'rescue',
    'parameters' => 
    array (
      'callback' => 
      array (
        'name' => 'callback',
        'default' => NULL,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'callable',
            'isIdentifier' => true,
          ),
        ),
        'isVariadic' => false,
        'byRef' => false,
        'isPromoted' => false,
        'attributes' => 
        array (
        ),
        'startLine' => 799,
        'endLine' => 799,
        'startColumn' => 21,
        'endColumn' => 38,
        'parameterIndex' => 0,
        'isOptional' => false,
      ),
      'rescue' => 
      array (
        'name' => 'rescue',
        'default' => 
        array (
          'code' => '\\null',
          'attributes' => 
          array (
            'startLine' => 799,
            'endLine' => 799,
            'startTokenPos' => 3550,
            'startFilePos' => 21607,
            'endTokenPos' => 3550,
            'endFilePos' => 21610,
          ),
        ),
        'type' => NULL,
        'isVariadic' => false,
        'byRef' => false,
        'isPromoted' => false,
        'attributes' => 
        array (
        ),
        'startLine' => 799,
        'endLine' => 799,
        'startColumn' => 41,
        'endColumn' => 54,
        'parameterIndex' => 1,
        'isOptional' => true,
      ),
      'report' => 
      array (
        'name' => 'report',
        'default' => 
        array (
          'code' => '\\true',
          'attributes' => 
          array (
            'startLine' => 799,
            'endLine' => 799,
            'startTokenPos' => 3557,
            'startFilePos' => 21623,
            'endTokenPos' => 3557,
            'endFilePos' => 21626,
          ),
        ),
        'type' => NULL,
        'isVariadic' => false,
        'byRef' => false,
        'isPromoted' => false,
        'attributes' => 
        array (
        ),
        'startLine' => 799,
        'endLine' => 799,
        'startColumn' => 57,
        'endColumn' => 70,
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
 * Catch a potential exception and return a default value.
 *
 * @template TValue
 * @template TFallback
 *
 * @param  callable(): TValue  $callback
 * @param  (callable(\\Throwable): TFallback)|TFallback  $rescue
 * @param  bool|callable(\\Throwable): bool  $report
 * @return TValue|TFallback
 */',
    'startLine' => 799,
    'endLine' => 810,
    'startColumn' => 5,
    'endColumn' => 5,
    'couldThrow' => false,
    'isClosure' => false,
    'isGenerator' => false,
    'isVariadic' => false,
    'isStatic' => false,
    'namespace' => NULL,
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'rescue',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../laravel/framework/src/Illuminate/Foundation/helpers.php',
      ),
    ),
  ),
));