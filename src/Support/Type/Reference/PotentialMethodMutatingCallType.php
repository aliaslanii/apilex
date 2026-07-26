<?php

namespace AliAslani\Scramble\Support\Type\Reference;

use AliAslani\Scramble\Support\Type\Type;

class PotentialMethodMutatingCallType extends AbstractReferenceType
{
    public function __construct(
        public Type $callee,
        public string $methodName,
        /** @var Type[] $arguments */
        public array $arguments,
    ) {}

    public function nodes(): array
    {
        return ['callee', 'arguments'];
    }

    public function toString(): string
    {
        $argsTypes = implode(
            ', ',
            array_map(fn ($t) => $t->toString(), $this->arguments),
        );

        return "self-out-(#{$this->callee->toString()}).{$this->methodName}($argsTypes)";
    }
}
