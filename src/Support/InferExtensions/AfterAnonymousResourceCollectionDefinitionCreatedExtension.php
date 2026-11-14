<?php

namespace AliAslani\Apilex\Support\InferExtensions;

use AliAslani\Apilex\Infer\Extensions\AfterClassDefinitionCreatedExtension;
use AliAslani\Apilex\Infer\Extensions\Event\ClassDefinitionCreatedEvent;
use AliAslani\Apilex\Infer\Scope\Index;
use AliAslani\Apilex\Support\Type\FunctionType;
use AliAslani\Apilex\Support\Type\Generic;
use AliAslani\Apilex\Support\Type\GenericClassStringType;
use AliAslani\Apilex\Support\Type\TemplatePlaceholderType;
use AliAslani\Apilex\Support\Type\VoidType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class AfterAnonymousResourceCollectionDefinitionCreatedExtension implements AfterClassDefinitionCreatedExtension
{
    public function __construct(private Index $index) {}

    public function shouldHandle(string $name): bool
    {
        return $name === AnonymousResourceCollection::class;
    }

    public function afterClassDefinitionCreated(ClassDefinitionCreatedEvent $event): void
    {
        $definition = $event->classDefinition;

        if ($definition->parentFqn) {
            $definition->templateTypes = $this->index->getClass($definition->parentFqn)->templateTypes ?? [];
        }

        $tResource = collect($definition->templateTypes)->firstOrFail('name', 'TResource');
        $tCollects = collect($definition->templateTypes)->firstOrFail('name', 'TCollects');

        $definition->methods['__construct'] = new ShallowFunctionDefinition(
            type: new FunctionType(
                name: '__construct',
                arguments: [
                    'resource' => $tResource,
                    'collects' => new GenericClassStringType($tCollects),
                ],
                returnType: new VoidType,
            ),
            definingClassName: JsonResource::class,
            // @todo now required, but should not be required!
            selfOutType: new Generic('self', [$tResource, new TemplatePlaceholderType, $tCollects]),
        );
    }
}
