<?php declare(strict_types = 1);

// odsl-/Users/aliaslani/Developer/apilex/src/Support/RuleTransforming/RuleSetToSchemaTransformer.php-PHPStan\BetterReflection\Reflection\ReflectionClass-AliAslani\Scramble\Support\RuleTransforming\RuleSetToSchemaTransformer
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.23-bd1a6ebb5541fdafeb14f1eb9343e5c62cdf0ba43c6fc8bf5004de27c699bf7b',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'filename' => '/Users/aliaslani/Developer/apilex/src/Support/RuleTransforming/RuleSetToSchemaTransformer.php',
      ),
    ),
    'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
    'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
    'shortName' => 'RuleSetToSchemaTransformer',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Transforms a set of validation rules to JSON schema. "Rule set" is a set of rules that are applied to the same
 * piece of data. For example, when writing request validation, every attribute is associated with a rule set:
 * ```php
 * $request->validate([\'foo\' => [\'required\', \'boolean\']]);
 * ```
 * In this example, the rule set is `[\'required\', \'boolean\']`.
 * Rules are processed in order defined in `static::RULES_PRIORITY` – this is needed so the type defining rules are
 * processed first.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 29,
    'endLine' => 205,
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
      'RULES_PRIORITY' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'name' => 'RULES_PRIORITY',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'bool\', \'boolean\', \'numeric\', \'int\', \'integer\', \'file\', \'image\', \'string\', \'array\', \'exists\']',
          'attributes' => 
          array (
            'startLine' => 31,
            'endLine' => 33,
            'startTokenPos' => 92,
            'startFilePos' => 1276,
            'endTokenPos' => 124,
            'endFilePos' => 1384,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 31,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
      'IGNORE_STRINGABLE_RULES' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'name' => 'IGNORE_STRINGABLE_RULES',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\\Illuminate\\Validation\\Rules\\RequiredIf::class, \\Illuminate\\Validation\\Rules\\ExcludeIf::class, \\Illuminate\\Validation\\Rules\\ProhibitedIf::class, \\Illuminate\\Validation\\Rules\\Enum::class]',
          'attributes' => 
          array (
            'startLine' => 35,
            'endLine' => 40,
            'startTokenPos' => 135,
            'startFilePos' => 1432,
            'endTokenPos' => 157,
            'endFilePos' => 1541,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 35,
        'endLine' => 40,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
      'openApiTransformer' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'name' => 'openApiTransformer',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Support\\Generator\\TypeTransformer',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 43,
        'endLine' => 43,
        'startColumn' => 9,
        'endColumn' => 51,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'config' => 
      array (
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'name' => 'config',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'AliAslani\\Scramble\\Configuration\\RuleTransformers',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 44,
        'endLine' => 44,
        'startColumn' => 9,
        'endColumn' => 40,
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
          'openApiTransformer' => 
          array (
            'name' => 'openApiTransformer',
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
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 43,
            'endLine' => 43,
            'startColumn' => 9,
            'endColumn' => 51,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'config' => 
          array (
            'name' => 'config',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Configuration\\RuleTransformers',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 44,
            'endLine' => 44,
            'startColumn' => 9,
            'endColumn' => 40,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 42,
        'endLine' => 45,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'transform' => 
      array (
        'name' => 'transform',
        'parameters' => 
        array (
          'rules' => 
          array (
            'name' => 'rules',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 51,
            'endLine' => 51,
            'startColumn' => 9,
            'endColumn' => 20,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'initialType' => 
          array (
            'name' => 'initialType',
            'default' => 
            array (
              'code' => 'new \\AliAslani\\Scramble\\Support\\Generator\\Types\\UnknownType()',
              'attributes' => 
              array (
                'startLine' => 52,
                'endLine' => 52,
                'startTokenPos' => 206,
                'startFilePos' => 1818,
                'endTokenPos' => 208,
                'endFilePos' => 1832,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
                'isIdentifier' => false,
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
            'startColumn' => 9,
            'endColumn' => 50,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 53,
                'endLine' => 53,
                'startTokenPos' => 218,
                'startFilePos' => 1878,
                'endTokenPos' => 218,
                'endFilePos' => 1881,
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
                      'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleTransformerContext',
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
            'startLine' => 53,
            'endLine' => 53,
            'startColumn' => 9,
            'endColumn' => 47,
            'parameterIndex' => 2,
            'isOptional' => true,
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
        'docComment' => '/**
 * @param  RuleSet  $rules
 */',
        'startLine' => 50,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'transformToSchema' => 
      array (
        'name' => 'transformToSchema',
        'parameters' => 
        array (
          'rules' => 
          array (
            'name' => 'rules',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Support\\Collection',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 70,
            'endLine' => 70,
            'startColumn' => 42,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'initialType' => 
          array (
            'name' => 'initialType',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 70,
            'endLine' => 70,
            'startColumn' => 61,
            'endColumn' => 84,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'context' => 
          array (
            'name' => 'context',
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
                      'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleTransformerContext',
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
            'startLine' => 70,
            'endLine' => 70,
            'startColumn' => 87,
            'endColumn' => 118,
            'parameterIndex' => 2,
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
        'docComment' => '/**
 * @param  Collection<int, Rule>  $rules
 */',
        'startLine' => 70,
        'endLine' => 94,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'handledUsingExtension' => 
      array (
        'name' => 'handledUsingExtension',
        'parameters' => 
        array (
          'rule' => 
          array (
            'name' => 'rule',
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
                      'name' => 'object',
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
            'startLine' => 96,
            'endLine' => 96,
            'startColumn' => 46,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 96,
            'endLine' => 96,
            'startColumn' => 67,
            'endColumn' => 83,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleTransformerContext',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 96,
            'endLine' => 96,
            'startColumn' => 86,
            'endColumn' => 116,
            'parameterIndex' => 2,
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
                  'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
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
        'startLine' => 96,
        'endLine' => 116,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'transformStringRuleToSchema' => 
      array (
        'name' => 'transformStringRuleToSchema',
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
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 118,
            'endLine' => 118,
            'startColumn' => 52,
            'endColumn' => 68,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'rule' => 
          array (
            'name' => 'rule',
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
            'startLine' => 118,
            'endLine' => 118,
            'startColumn' => 71,
            'endColumn' => 82,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleTransformerContext',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 118,
            'endLine' => 118,
            'startColumn' => 85,
            'endColumn' => 115,
            'parameterIndex' => 2,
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
        'startLine' => 118,
        'endLine' => 129,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'transformRuleValueToSchema' => 
      array (
        'name' => 'transformRuleValueToSchema',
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
                'name' => 'AliAslani\\Scramble\\Support\\Generator\\Types\\Type',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 134,
            'endLine' => 134,
            'startColumn' => 51,
            'endColumn' => 67,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'rule' => 
          array (
            'name' => 'rule',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 134,
            'endLine' => 134,
            'startColumn' => 70,
            'endColumn' => 74,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleTransformerContext',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 134,
            'endLine' => 134,
            'startColumn' => 77,
            'endColumn' => 107,
            'parameterIndex' => 2,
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
        'docComment' => '/**
 * @param  object  $rule
 */',
        'startLine' => 134,
        'endLine' => 143,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'checkIfRequired' => 
      array (
        'name' => 'checkIfRequired',
        'parameters' => 
        array (
          'rules' => 
          array (
            'name' => 'rules',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Support\\Collection',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 148,
            'endLine' => 148,
            'startColumn' => 40,
            'endColumn' => 56,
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
                  'name' => 'bool',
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
        'docComment' => '/**
 * @param  Collection<int, Rule>  $rules
 */',
        'startLine' => 148,
        'endLine' => 159,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'normalizeAndPrioritizeRules' => 
      array (
        'name' => 'normalizeAndPrioritizeRules',
        'parameters' => 
        array (
          'rules' => 
          array (
            'name' => 'rules',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 165,
            'endLine' => 165,
            'startColumn' => 56,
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
            'name' => 'Illuminate\\Support\\Collection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  RuleSet  $rules
 * @return Collection<int, Rule>
 */',
        'startLine' => 165,
        'endLine' => 190,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'aliasName' => NULL,
      ),
      'rulesSorter' => 
      array (
        'name' => 'rulesSorter',
        'parameters' => 
        array (
          'rule' => 
          array (
            'name' => 'rule',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 195,
            'endLine' => 195,
            'startColumn' => 43,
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
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  Rule  $rule
 */',
        'startLine' => 195,
        'endLine' => 204,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'AliAslani\\Scramble\\Support\\RuleTransforming',
        'declaringClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'implementingClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
        'currentClassName' => 'AliAslani\\Scramble\\Support\\RuleTransforming\\RuleSetToSchemaTransformer',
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