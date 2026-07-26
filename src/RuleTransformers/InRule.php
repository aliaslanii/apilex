<?php

namespace AliAslani\Scramble\RuleTransformers;

use AliAslani\Scramble\Contracts\RuleTransformer;
use AliAslani\Scramble\Support\Generator\Types\ArrayType;
use AliAslani\Scramble\Support\Generator\Types\Type;
use AliAslani\Scramble\Support\RuleTransforming\NormalizedRule;
use AliAslani\Scramble\Support\RuleTransforming\RuleTransformerContext;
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
