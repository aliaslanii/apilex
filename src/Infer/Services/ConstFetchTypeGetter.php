<?php

namespace AliAslani\Scramble\Infer\Services;

use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Support\Type\EnumCaseType;
use AliAslani\Scramble\Support\Type\GenericClassStringType;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeHelper;
use AliAslani\Scramble\Support\Type\UnknownType;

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
