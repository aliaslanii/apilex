<?php

namespace AliAslani\Apilex\Infer\Services;

use AliAslani\Apilex\Infer\Scope\Scope;
use AliAslani\Apilex\Support\Type\EnumCaseType;
use AliAslani\Apilex\Support\Type\GenericClassStringType;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;
use AliAslani\Apilex\Support\Type\TypeHelper;
use AliAslani\Apilex\Support\Type\UnknownType;

class ConstFetchTypeGetter
{
    public function __invoke(Scope $scope, string $className, string $constName): Type
    {
        if ($constName === 'class') {
            return new GenericClassStringType(new ObjectType($className));
        }

        try {
            $constantReflection = new \ReflectionClassConstant($className, $constName); // @phpstan-ignore argument.type
            $constantValue = $constantReflection->getValue();

            if ($constantReflection->isEnumCase()) {
                return new EnumCaseType($className, $constName);
            }

            $type = TypeHelper::createTypeFromValue($constantValue);

            if ($type) {
                return $type;
            }
        } catch (\ReflectionException $e) {
            return new UnknownType('Cannot get const value');
        }

        return new UnknownType('ConstFetchTypeGetter is not yet implemented fully for non-class const fetches.');
    }
}
