<?php

namespace AliAslani\Apilex\Support\InferExtensions;

use AliAslani\Apilex\Infer\Definition\ClassPropertyDefinition;
use AliAslani\Apilex\Infer\Extensions\AfterClassDefinitionCreatedExtension;
use AliAslani\Apilex\Infer\Extensions\Event\ClassDefinitionCreatedEvent;
use AliAslani\Apilex\Infer\Scope\Index;
use AliAslani\Apilex\Support\Type\ArrayType;
use AliAslani\Apilex\Support\Type\FunctionType;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\GenericClassStringType;
use AliAslani\Apilex\Support\Type\IntegerType;
use AliAslani\Apilex\Support\Type\MixedType;
use AliAslani\Apilex\Support\Type\TemplateType;
use AliAslani\Apilex\Support\Type\UnknownType;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;

class AfterResourceCollectionDefinitionCreatedExtension implements AfterClassDefinitionCreatedExtension
{
    public function __construct(private Index $index) {}

    public function shouldHandle(string $name): bool
    {
        return $name === ResourceCollection::class;
    }

    public function afterClassDefinitionCreated(ClassDefinitionCreatedEvent $event): void
    {
        $definition = $event->classDefinition;

        if ($definition->parentFqn) {
            $definition->templateTypes = $this->index->getClass($definition->parentFqn)->templateTypes ?? [];
        }

        $definition->templateTypes[] = $tCollects = new TemplateType(
            'TCollects', // @todo rename to TCollectedResource
            default: new UnknownType,
        );

        $definition->properties['collects'] = new ClassPropertyDefinition(
            type: new GenericClassStringType($tCollects),
            attributes: [],
        );

        $definition->properties['collection'] = new ClassPropertyDefinition(
            type: new Generic(Collection::class, [
                new IntegerType,
                $tCollects,
            ]),
            attributes: [],
        );

        $definition->methods['toArray'] = new ShallowFunctionDefinition(
            type: new FunctionType(
                name: 'toArray',
                arguments: [
                    'resource' => new MixedType,
                ],
                returnType: new ArrayType($tCollects),
            ),
            definingClassName: ResourceCollection::class,
        );
    }
}
