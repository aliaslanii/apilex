<?php

namespace AliAslani\Apilex\RuleTransformers;

use AliAslani\Apilex\Contracts\RuleTransformer;
use AliAslani\Apilex\Support\Generator\Types\ArrayType;
use AliAslani\Apilex\Support\Generator\Types\Type;
use AliAslani\Apilex\Support\RuleTransforming\NormalizedRule;
use AliAslani\Apilex\Support\RuleTransforming\RuleTransformerContext;
use Illuminate\Support\Stringable;

class InRule implements RuleTransformer
{
    public function shouldHandle(NormalizedRule $rule): bool
    {
        return $rule->is('in');
    }

    public function toSchema(Type $previous, NormalizedRule $rule, RuleTransformerContext $context): Type
    {
        $enum = collect($rule->parameters)
            ->mapInto(Stringable::class)
            ->map(fn (Stringable $v) => (string) $v->trim('"')->replace('""', '"'))
            ->values()
            ->all();

        if ($previous instanceof ArrayType) {
            $previous->items->enum($enum);

            return $previous;
        }

        return $previous->enum($enum);
    }
}
