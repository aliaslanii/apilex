<?php declare(strict_types = 1);

// ftm-/Users/aliaslani/Developer/apilex/src/Infer/Flow/ExpressionTypeInferrer.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v5-2.3.2',
   'data' => 
  array (
    0 => 
    array (
      '2b9e00c32ec2a84a43cbd595478f60aa' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'c194c9f617bc2cadfa735d9e63c6c1c3' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => '__construct',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '8a91604afef80815b3b8119eaebf207f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'resetCache',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '481c8e6fbe65c97d4bfaa4417b2e412e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'infer',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'eb9fee9e26eb7492778b51e70c102410' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'inferNewCall',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '4f97aa127970ad9d4304526a9c889e7b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'inferMethodCall',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'a157fd5123c064d304b029da509794ee' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'inferStaticCall',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'dacb1da47e5ae048403057b33e18683f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'inferFuncCall',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'c0252ca64686c405e62ec58ec0b21ae0' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'inferPropertyFetch',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '83e3223a56967b7c48e258051562b0d2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
         'uses' => 
        array (
          'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
          'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
          'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
          'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
          'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
          'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
          'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
          'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
          'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
          'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
          'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
          'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
          'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
          'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
          'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
          'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
          'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
          'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
          'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
          'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
          'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
          'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
          'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
          'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
          'closure' => 'Closure',
          'phpparsernode' => 'PhpParser\\Node',
          'expr' => 'PhpParser\\Node\\Expr',
          'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
          'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
        ),
         'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
         'functionName' => 'inferArgsTypes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'AliAslani\\Scramble\\Infer\\Flow',
           'uses' => 
          array (
            'nodetypesresolver' => 'AliAslani\\Scramble\\Infer\\Scope\\NodeTypesResolver',
            'scope' => 'AliAslani\\Scramble\\Infer\\Scope\\Scope',
            'booleannottypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\BooleanNotTypeGetter',
            'casttypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\CastTypeGetter',
            'classconstfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ClassConstFetchTypeGetter',
            'constfetchtypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ConstFetchTypeGetter',
            'scalartypegetter' => 'AliAslani\\Scramble\\Infer\\SimpleTypeGetters\\ScalarTypeGetter',
            'arrayitemtype_' => 'AliAslani\\Scramble\\Support\\Type\\ArrayItemType_',
            'arraytype' => 'AliAslani\\Scramble\\Support\\Type\\ArrayType',
            'booleantype' => 'AliAslani\\Scramble\\Support\\Type\\BooleanType',
            'callablestringtype' => 'AliAslani\\Scramble\\Support\\Type\\CallableStringType',
            'coalescetype' => 'AliAslani\\Scramble\\Support\\Type\\CoalesceType',
            'keyedarraytype' => 'AliAslani\\Scramble\\Support\\Type\\KeyedArrayType',
            'nevertype' => 'AliAslani\\Scramble\\Support\\Type\\NeverType',
            'offsetaccesstype' => 'AliAslani\\Scramble\\Support\\Type\\OffsetAccessType',
            'callablecallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\CallableCallReferenceType',
            'methodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\MethodCallReferenceType',
            'newcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\NewCallReferenceType',
            'propertyfetchreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\PropertyFetchReferenceType',
            'staticmethodcallreferencetype' => 'AliAslani\\Scramble\\Support\\Type\\Reference\\StaticMethodCallReferenceType',
            'selftype' => 'AliAslani\\Scramble\\Support\\Type\\SelfType',
            'type' => 'AliAslani\\Scramble\\Support\\Type\\Type',
            'union' => 'AliAslani\\Scramble\\Support\\Type\\Union',
            'unknowntype' => 'AliAslani\\Scramble\\Support\\Type\\UnknownType',
            'closure' => 'Closure',
            'phpparsernode' => 'PhpParser\\Node',
            'expr' => 'PhpParser\\Node\\Expr',
            'nullsafemethodcall' => 'PhpParser\\Node\\Expr\\NullsafeMethodCall',
            'nullsafepropertyfetch' => 'PhpParser\\Node\\Expr\\NullsafePropertyFetch',
          ),
           'className' => 'AliAslani\\Scramble\\Infer\\Flow\\ExpressionTypeInferrer',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/Users/aliaslani/Developer/apilex/src/Infer/Flow/ExpressionTypeInferrer.php' => '7dc75340a2de585601ff5da655e52fcc0603e5a99bdc0b2e170aa3acdd9947c3',
    ),
  ),
));