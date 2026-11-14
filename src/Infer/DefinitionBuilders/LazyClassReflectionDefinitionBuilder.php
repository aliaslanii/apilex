<?php

namespace AliAslani\Apilex\Infer\DefinitionBuilders;

use AliAslani\Apilex\Infer\Contracts\ClassDefinitionBuilder;
use AliAslani\Apilex\Infer\Contracts\Index as IndexContract;
use AliAslani\Apilex\Infer\Definition\AttributeDefinition;
use AliAslani\Apilex\Infer\Definition\ClassDefinition;
use AliAslani\Apilex\Infer\Definition\ClassPropertyDefinition;
use AliAslani\Apilex\Infer\Definition\LazyShallowClassDefinition;
use AliAslani\Apilex\Infer\Definition\PendingDocComment;
use AliAslani\Apilex\Infer\Definition\PropertyVisibility;
use AliAslani\Apilex\Support\Type\TemplateType;
use AliAslani\Apilex\Support\Type\TypeHelper;
use AliAslani\Apilex\Support\Type\UnknownType;
use Illuminate\Support\Str;
use ReflectionClass;

class LazyClassReflectionDefinitionBuilder implements ClassDefinitionBuilder
{
    use BuildsPropertyType;

    public function __construct(
        public IndexContract $index,
        public ReflectionClass $reflection,
    ) {}

    public function build(): LazyShallowClassDefinition
    {
        $propertyPhpDocTypeExtractor = new ReflectionPropertyPhpDocTypeExtractor($this->reflection);

        $parentDefinition = ($parentName = ($this->reflection->getParentClass() ?: null)?->name)
            ? ($this->index->getClass($parentName)?->getData() ?? new ClassDefinition(name: ''))
            : new ClassDefinition(name: '');

        $classDefinitionData = new ClassDefinition(
            name: $this->reflection->name,
            templateTypes: $parentDefinition->templateTypes,
            properties: array_map(fn ($pd) => clone $pd, $parentDefinition->properties ?: []),
            methods: $parentDefinition->methods ?: [],
            parentFqn: $parentName ?? null,
        );

        /*
         * Traits get analyzed by embracing default behavior of PHP reflection: reflection properties and
         * reflection methods get copied into the class that uses the trait.
         */

        foreach ($this->reflection->getProperties() as $reflectionProperty) {
            if ($reflectionProperty->class !== $this->reflection->name) {
                continue;
            }

            if ($reflectionProperty->isStatic()) {
                $phpDocType = $propertyPhpDocTypeExtractor->getType($reflectionProperty->name);

                $declarationType = ($reflectionPropertyType = $reflectionProperty->getType())
                    ? TypeHelper::createTypeFromReflectionType($reflectionPropertyType)
                    : new UnknownType;

                $classDefinitionData->properties[$reflectionProperty->name] = new ClassPropertyDefinition(
                    type: $reflectionProperty->hasDefaultValue()
                        ? (TypeHelper::createTypeFromValue($reflectionProperty->getDefaultValue()) ?: $this->buildPropertyType($declarationType, $phpDocType))
                        : $this->buildPropertyType($declarationType, $phpDocType),
                    isStatic: $reflectionProperty->isStatic(),
                    visibility: PropertyVisibility::fromReflectionProperty($reflectionProperty),
                    attributes: AttributeDefinition::fromReflectionAttributesArray($reflectionProperty->getAttributes()),
                    pendingDocComment: ($docComment = $reflectionProperty->getDocComment() ?: null)
                        ? new PendingDocComment($docComment, declaringClass: $this->reflection->name)
                        : null,
                );
            } else {
                $phpDocType = $propertyPhpDocTypeExtractor->getType($reflectionProperty->name);

                $declarationType = ($reflectionPropertyType = $reflectionProperty->getType())
                    ? TypeHelper::createTypeFromReflectionType($reflectionPropertyType)
                    : new UnknownType;

                $classDefinitionData->properties[$reflectionProperty->name] = new ClassPropertyDefinition(
                    type: $t = new TemplateType(
                        'T'.Str::studly($reflectionProperty->name),
                        is: $this->buildPropertyType($declarationType, $phpDocType),
                    ),
                    defaultType: $reflectionProperty->hasDefaultValue()
                        ? TypeHelper::createTypeFromValue($reflectionProperty->getDefaultValue())
                        : null,
                    visibility: PropertyVisibility::fromReflectionProperty($reflectionProperty),
                    attributes: AttributeDefinition::fromReflectionAttributesArray($reflectionProperty->getAttributes()),
                    pendingDocComment: ($docComment = $reflectionProperty->getDocComment() ?: null)
                        ? new PendingDocComment($docComment, declaringClass: $this->reflection->name)
                        : null,
                );
                $classDefinitionData->templateTypes[] = $t;
            }
        }

        foreach ($propertyPhpDocTypeExtractor->getClassDefinedPropertyTypes() as $name => $type) {
            if ($this->reflection->hasProperty($name)) {
                continue;
            }

            $classDefinitionData->properties[$name] = new ClassPropertyDefinition(
                type: $type,
                visibility: PropertyVisibility::Public,
            );
        }

        return new LazyShallowClassDefinition($classDefinitionData);
    }
}
