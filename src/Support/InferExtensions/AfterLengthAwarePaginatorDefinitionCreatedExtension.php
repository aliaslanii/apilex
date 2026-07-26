<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\Extensions\AfterClassDefinitionCreatedExtension;
use AliAslani\Scramble\Infer\Extensions\Event\ClassDefinitionCreatedEvent;
use AliAslani\Scramble\Support\PhpDoc;
use AliAslani\Scramble\Support\Type\ArrayItemType_;
use AliAslani\Scramble\Support\Type\ArrayType;
use AliAslani\Scramble\Support\Type\BooleanType;
use AliAslani\Scramble\Support\Type\FunctionType;
use AliAslani\Scramble\Support\Type\IntegerRangeType;
use AliAslani\Scramble\Support\Type\KeyedArrayType;
use AliAslani\Scramble\Support\Type\NullType;
use AliAslani\Scramble\Support\Type\StringType;
use AliAslani\Scramble\Support\Type\TemplateType;
use AliAslani\Scramble\Support\Type\Union;
use Illuminate\Pagination\LengthAwarePaginator;

class AfterLengthAwarePaginatorDefinitionCreatedExtension implements AfterClassDefinitionCreatedExtension
{
    public function shouldHandle(string $name): bool
    {
        return $name === LengthAwarePaginator::class;
    }

    public function afterClassDefinitionCreated(ClassDefinitionCreatedEvent $event): void
    {
        $definition = $event->classDefinition;

        /** Laravel 10.x compatibility layer */
        if (! collect($definition->templateTypes)->firstWhere('name', 'TKey')) {
            $definition->templateTypes[] = new TemplateType('TKey');
        }
        if (! $tValue = collect($definition->templateTypes)->firstWhere('name', 'TValue')) {
            $tValue = $definition->templateTypes[] = new TemplateType('TValue');
        }

        $definition->methods['toArray'] = new ShallowFunctionDefinition(
            type: new FunctionType(
                name: 'toArray',
                arguments: [],
                returnType: new KeyedArrayType([
                    new ArrayItemType_('current_page', new IntegerRangeType(min: 1)),
                    new ArrayItemType_('data', new ArrayType($tValue)),
                    new ArrayItemType_('first_page_url', new Union([new StringType, new NullType])),
                    new ArrayItemType_('from', new Union([new IntegerRangeType(min: 1), new NullType])),
                    new ArrayItemType_('last_page_url', new Union([new StringType, new NullType])),
                    new ArrayItemType_('last_page', new IntegerRangeType(min: 1)),
                    tap(new ArrayItemType_('links', new ArrayType), function (ArrayItemType_ $t) {
                        $t->setAttribute('docNode', PhpDoc::parse('/** Generated paginator links. */'));
                        $linkObject = new KeyedArrayType([
                            new ArrayItemType_('url', new Union([new StringType, new NullType])),
                            new ArrayItemType_('label', new StringType),
                            new ArrayItemType_('active', new BooleanType),
                        ]);
                        $t->value = new ArrayType($linkObject);
                    }),
                    new ArrayItemType_('next_page_url', new Union([new StringType, new NullType])),
                    tap(new ArrayItemType_('path', new Union([new StringType, new NullType])), function (ArrayItemType_ $t) {
                        $t->setAttribute('docNode', PhpDoc::parse('/** Base path for paginator generated URLs. */'));
                    }),
                    tap(new ArrayItemType_('per_page', new IntegerRangeType(min: 0)), function (ArrayItemType_ $t) {
                        $t->setAttribute('docNode', PhpDoc::parse('/** Number of items shown per page. */'));
                    }),
                    new ArrayItemType_('prev_page_url', new Union([new StringType, new NullType])),
                    tap(new ArrayItemType_('to', new Union([new IntegerRangeType(min: 1), new NullType])), function (ArrayItemType_ $t) {
                        $t->setAttribute('docNode', PhpDoc::parse('/** Number of the last item in the slice. */'));
                    }),
                    tap(new ArrayItemType_('total', new IntegerRangeType(min: 0)), function (ArrayItemType_ $t) {
                        $t->setAttribute('docNode', PhpDoc::parse('/** Total number of items being paginated. */'));
                    }),
                ]),
            ),
            definingClassName: LengthAwarePaginator::class,
        );
    }
}
