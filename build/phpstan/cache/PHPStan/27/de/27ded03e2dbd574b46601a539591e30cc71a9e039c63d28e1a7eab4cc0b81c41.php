<?php declare(strict_types = 1);

// osfsl-/Users/aliaslani/Developer/apilex/vendor/composer/../nunomaduro/collision/src/ConsoleColor.php-PHPStan\BetterReflection\Reflection\ReflectionClass-NunoMaduro\Collision\ConsoleColor
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-c67263efb098bd3b7512cd2d1aac874297c933008fba26f8f881b2074905b60c-8.4.23-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'NunoMaduro\\Collision\\ConsoleColor',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../nunomaduro/collision/src/ConsoleColor.php',
      ),
    ),
    'namespace' => 'NunoMaduro\\Collision',
    'name' => 'NunoMaduro\\Collision\\ConsoleColor',
    'shortName' => 'ConsoleColor',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @internal
 *
 * @final
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 16,
    'endLine' => 236,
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
      'FOREGROUND' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'FOREGROUND',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '38',
          'attributes' => 
          array (
            'startLine' => 18,
            'endLine' => 18,
            'startTokenPos' => 46,
            'startFilePos' => 294,
            'endTokenPos' => 46,
            'endFilePos' => 295,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 18,
        'endLine' => 18,
        'startColumn' => 5,
        'endColumn' => 33,
      ),
      'BACKGROUND' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'BACKGROUND',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '48',
          'attributes' => 
          array (
            'startLine' => 20,
            'endLine' => 20,
            'startTokenPos' => 57,
            'startFilePos' => 329,
            'endTokenPos' => 57,
            'endFilePos' => 330,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 20,
        'endLine' => 20,
        'startColumn' => 5,
        'endColumn' => 33,
      ),
      'COLOR256_REGEXP' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'COLOR256_REGEXP',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'~^(bg_)?color_(\\d{1,3})$~\'',
          'attributes' => 
          array (
            'startLine' => 22,
            'endLine' => 22,
            'startTokenPos' => 68,
            'startFilePos' => 369,
            'endTokenPos' => 68,
            'endFilePos' => 395,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 22,
        'endLine' => 22,
        'startColumn' => 5,
        'endColumn' => 63,
      ),
      'RESET_STYLE' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'RESET_STYLE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0',
          'attributes' => 
          array (
            'startLine' => 24,
            'endLine' => 24,
            'startTokenPos' => 79,
            'startFilePos' => 430,
            'endTokenPos' => 79,
            'endFilePos' => 430,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 33,
      ),
      'STYLES' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'STYLES',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'none\' => null, \'bold\' => \'1\', \'dark\' => \'2\', \'italic\' => \'3\', \'underline\' => \'4\', \'blink\' => \'5\', \'reverse\' => \'7\', \'concealed\' => \'8\', \'default\' => \'39\', \'black\' => \'30\', \'red\' => \'31\', \'green\' => \'32\', \'yellow\' => \'33\', \'blue\' => \'34\', \'magenta\' => \'35\', \'cyan\' => \'36\', \'light_gray\' => \'37\', \'dark_gray\' => \'90\', \'light_red\' => \'91\', \'light_green\' => \'92\', \'light_yellow\' => \'93\', \'light_blue\' => \'94\', \'light_magenta\' => \'95\', \'light_cyan\' => \'96\', \'white\' => \'97\', \'bg_default\' => \'49\', \'bg_black\' => \'40\', \'bg_red\' => \'41\', \'bg_green\' => \'42\', \'bg_yellow\' => \'43\', \'bg_blue\' => \'44\', \'bg_magenta\' => \'45\', \'bg_cyan\' => \'46\', \'bg_light_gray\' => \'47\', \'bg_dark_gray\' => \'100\', \'bg_light_red\' => \'101\', \'bg_light_green\' => \'102\', \'bg_light_yellow\' => \'103\', \'bg_light_blue\' => \'104\', \'bg_light_magenta\' => \'105\', \'bg_light_cyan\' => \'106\', \'bg_white\' => \'107\']',
          'attributes' => 
          array (
            'startLine' => 29,
            'endLine' => 76,
            'startTokenPos' => 103,
            'startFilePos' => 522,
            'endTokenPos' => 399,
            'endFilePos' => 1732,
          ),
        ),
        'docComment' => '/** @var array */',
        'attributes' => 
        array (
        ),
        'startLine' => 29,
        'endLine' => 76,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
      'forceStyle' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'forceStyle',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 26,
            'endLine' => 26,
            'startTokenPos' => 90,
            'startFilePos' => 465,
            'endTokenPos' => 90,
            'endFilePos' => 469,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 26,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'themes' => 
      array (
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'name' => 'themes',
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
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 78,
            'startTokenPos' => 410,
            'startFilePos' => 1764,
            'endTokenPos' => 411,
            'endFilePos' => 1765,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 78,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 31,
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
      'apply' => 
      array (
        'name' => 'apply',
        'parameters' => 
        array (
          'style' => 
          array (
            'name' => 'style',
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
                      'name' => 'array',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'string',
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
            'startLine' => 84,
            'endLine' => 84,
            'startColumn' => 27,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'text' => 
          array (
            'name' => 'text',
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
            'startLine' => 84,
            'endLine' => 84,
            'startColumn' => 48,
            'endColumn' => 59,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @throws InvalidStyleException
 * @throws InvalidArgumentException
 */',
        'startLine' => 84,
        'endLine' => 118,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'setForceStyle' => 
      array (
        'name' => 'setForceStyle',
        'parameters' => 
        array (
          'forceStyle' => 
          array (
            'name' => 'forceStyle',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 120,
            'endLine' => 120,
            'startColumn' => 35,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 120,
        'endLine' => 123,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'isStyleForced' => 
      array (
        'name' => 'isStyleForced',
        'parameters' => 
        array (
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
        'startLine' => 125,
        'endLine' => 128,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'setThemes' => 
      array (
        'name' => 'setThemes',
        'parameters' => 
        array (
          'themes' => 
          array (
            'name' => 'themes',
            'default' => NULL,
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
            'startLine' => 130,
            'endLine' => 130,
            'startColumn' => 31,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 130,
        'endLine' => 136,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'addTheme' => 
      array (
        'name' => 'addTheme',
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
            'startLine' => 138,
            'endLine' => 138,
            'startColumn' => 30,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'styles' => 
          array (
            'name' => 'styles',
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
                      'name' => 'array',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'string',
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
            'startLine' => 138,
            'endLine' => 138,
            'startColumn' => 44,
            'endColumn' => 63,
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
        ),
        'docComment' => NULL,
        'startLine' => 138,
        'endLine' => 154,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'getThemes' => 
      array (
        'name' => 'getThemes',
        'parameters' => 
        array (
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
        'docComment' => NULL,
        'startLine' => 156,
        'endLine' => 159,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'hasTheme' => 
      array (
        'name' => 'hasTheme',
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
            'startLine' => 161,
            'endLine' => 161,
            'startColumn' => 30,
            'endColumn' => 41,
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
        'startLine' => 161,
        'endLine' => 164,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'removeTheme' => 
      array (
        'name' => 'removeTheme',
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
            'startLine' => 166,
            'endLine' => 166,
            'startColumn' => 33,
            'endColumn' => 44,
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
        'startLine' => 166,
        'endLine' => 169,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'isSupported' => 
      array (
        'name' => 'isSupported',
        'parameters' => 
        array (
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
        'startLine' => 171,
        'endLine' => 183,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'are256ColorsSupported' => 
      array (
        'name' => 'are256ColorsSupported',
        'parameters' => 
        array (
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
        'startLine' => 185,
        'endLine' => 192,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'getPossibleStyles' => 
      array (
        'name' => 'getPossibleStyles',
        'parameters' => 
        array (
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
        'docComment' => NULL,
        'startLine' => 194,
        'endLine' => 197,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'themeSequence' => 
      array (
        'name' => 'themeSequence',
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
            'startLine' => 199,
            'endLine' => 199,
            'startColumn' => 36,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 199,
        'endLine' => 207,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'styleSequence' => 
      array (
        'name' => 'styleSequence',
        'parameters' => 
        array (
          'style' => 
          array (
            'name' => 'style',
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
            'startLine' => 209,
            'endLine' => 209,
            'startColumn' => 36,
            'endColumn' => 48,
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
        'startLine' => 209,
        'endLine' => 225,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'isValidStyle' => 
      array (
        'name' => 'isValidStyle',
        'parameters' => 
        array (
          'style' => 
          array (
            'name' => 'style',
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
            'startLine' => 227,
            'endLine' => 227,
            'startColumn' => 35,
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
        'startLine' => 227,
        'endLine' => 230,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'aliasName' => NULL,
      ),
      'escSequence' => 
      array (
        'name' => 'escSequence',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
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
                      'name' => 'string',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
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
            'startLine' => 232,
            'endLine' => 232,
            'startColumn' => 34,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 232,
        'endLine' => 235,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'NunoMaduro\\Collision',
        'declaringClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'implementingClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
        'currentClassName' => 'NunoMaduro\\Collision\\ConsoleColor',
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