<?php declare(strict_types = 1);

// osfsl-/Users/aliaslani/Developer/apilex/vendor/composer/../nikic/php-parser/lib/PhpParser/ConstExprEvaluator.php-PHPStan\BetterReflection\Reflection\ReflectionClass-PhpParser\ConstExprEvaluator
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6151c45ec5424204f849a3527c79e1687b74adbfdbdef6a404beff36b66335b4-8.4.23-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'PhpParser\\ConstExprEvaluator',
        'filename' => '/Users/aliaslani/Developer/apilex/vendor/composer/../nikic/php-parser/lib/PhpParser/ConstExprEvaluator.php',
      ),
    ),
    'namespace' => 'PhpParser',
    'name' => 'PhpParser\\ConstExprEvaluator',
    'shortName' => 'ConstExprEvaluator',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Evaluates constant expressions.
 *
 * This evaluator is able to evaluate all constant expressions (as defined by PHP), which can be
 * evaluated without further context. If a subexpression is not of this type, a user-provided
 * fallback evaluator is invoked. To support all constant expressions that are also supported by
 * PHP (and not already handled by this class), the fallback evaluator must be able to handle the
 * following node types:
 *
 *  * All Scalar\\MagicConst\\* nodes.
 *  * Expr\\ConstFetch nodes. Only null/false/true are already handled by this class.
 *  * Expr\\ClassConstFetch nodes.
 *
 * The fallback evaluator should throw ConstExprEvaluationException for nodes it cannot evaluate.
 *
 * The evaluation is dependent on runtime configuration in two respects: Firstly, floating
 * point to string conversions are affected by the precision ini setting. Secondly, they are also
 * affected by the LC_NUMERIC locale.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 29,
    'endLine' => 235,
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
      'fallbackEvaluator' => 
      array (
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'name' => 'fallbackEvaluator',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/** @var callable|null */',
        'attributes' => 
        array (
        ),
        'startLine' => 31,
        'endLine' => 31,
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
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'fallbackEvaluator' => 
          array (
            'name' => 'fallbackEvaluator',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 41,
                'endLine' => 41,
                'startTokenPos' => 61,
                'startFilePos' => 1550,
                'endTokenPos' => 61,
                'endFilePos' => 1553,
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
                      'name' => 'callable',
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 41,
            'endLine' => 41,
            'startColumn' => 33,
            'endColumn' => 67,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Create a constant expression evaluator.
 *
 * The provided fallback evaluator is invoked whenever a subexpression cannot be evaluated. See
 * class doc comment for more information.
 *
 * @param callable|null $fallbackEvaluator To call if subexpression cannot be evaluated
 */',
        'startLine' => 41,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluateSilently' => 
      array (
        'name' => 'evaluateSilently',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 66,
            'endLine' => 66,
            'startColumn' => 38,
            'endColumn' => 47,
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
 * Silently evaluates a constant expression into a PHP value.
 *
 * Thrown Errors, warnings or notices will be converted into a ConstExprEvaluationException.
 * The original source of the exception is available through getPrevious().
 *
 * If some part of the expression cannot be evaluated, the fallback evaluator passed to the
 * constructor will be invoked. By default, if no fallback is provided, an exception of type
 * ConstExprEvaluationException is thrown.
 *
 * See class doc comment for caveats and limitations.
 *
 * @param Expr $expr Constant expression to evaluate
 * @return mixed Result of evaluation
 *
 * @throws ConstExprEvaluationException if the expression cannot be evaluated or an error occurred
 */',
        'startLine' => 66,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluateDirectly' => 
      array (
        'name' => 'evaluateDirectly',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 101,
            'endLine' => 101,
            'startColumn' => 38,
            'endColumn' => 47,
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
 * Directly evaluates a constant expression into a PHP value.
 *
 * May generate Error exceptions, warnings or notices. Use evaluateSilently() to convert these
 * into a ConstExprEvaluationException.
 *
 * If some part of the expression cannot be evaluated, the fallback evaluator passed to the
 * constructor will be invoked. By default, if no fallback is provided, an exception of type
 * ConstExprEvaluationException is thrown.
 *
 * See class doc comment for caveats and limitations.
 *
 * @param Expr $expr Constant expression to evaluate
 * @return mixed Result of evaluation
 *
 * @throws ConstExprEvaluationException if the expression cannot be evaluated
 */',
        'startLine' => 101,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluate' => 
      array (
        'name' => 'evaluate',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 106,
            'endLine' => 106,
            'startColumn' => 31,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return mixed */',
        'startLine' => 106,
        'endLine' => 149,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluateArray' => 
      array (
        'name' => 'evaluateArray',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr\\Array_',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 151,
            'endLine' => 151,
            'startColumn' => 36,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 151,
        'endLine' => 163,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluateTernary' => 
      array (
        'name' => 'evaluateTernary',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr\\Ternary',
                'isIdentifier' => false,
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
            'startColumn' => 38,
            'endColumn' => 55,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return mixed */',
        'startLine' => 166,
        'endLine' => 174,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluateBinaryOp' => 
      array (
        'name' => 'evaluateBinaryOp',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr\\BinaryOp',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 177,
            'endLine' => 177,
            'startColumn' => 39,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return mixed */',
        'startLine' => 177,
        'endLine' => 222,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
        'aliasName' => NULL,
      ),
      'evaluateConstFetch' => 
      array (
        'name' => 'evaluateConstFetch',
        'parameters' => 
        array (
          'expr' => 
          array (
            'name' => 'expr',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpParser\\Node\\Expr\\ConstFetch',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 225,
            'endLine' => 225,
            'startColumn' => 41,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return mixed */',
        'startLine' => 225,
        'endLine' => 234,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'PhpParser',
        'declaringClassName' => 'PhpParser\\ConstExprEvaluator',
        'implementingClassName' => 'PhpParser\\ConstExprEvaluator',
        'currentClassName' => 'PhpParser\\ConstExprEvaluator',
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