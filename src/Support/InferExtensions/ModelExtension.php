<?php

namespace AliAslani\Scramble\Support\InferExtensions;

use AliAslani\Scramble\Infer\AutoResolvingArgumentTypeBag;
use AliAslani\Scramble\Infer\Extensions\Event\MethodCallEvent;
use AliAslani\Scramble\Infer\Extensions\Event\PropertyFetchEvent;
use AliAslani\Scramble\Infer\Extensions\Event\StaticMethodCallEvent;
use AliAslani\Scramble\Infer\Extensions\MethodReturnTypeExtension;
use AliAslani\Scramble\Infer\Extensions\PropertyTypeExtension;
use AliAslani\Scramble\Infer\Extensions\StaticMethodReturnTypeExtension;
use AliAslani\Scramble\Infer\Scope\GlobalScope;
use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Infer\Services\ReferenceTypeResolver;
use AliAslani\Scramble\Support\InferExtensions\Concerns\ExtractsLiteralArrayKeys;
use AliAslani\Scramble\Support\ResponseExtractor\ModelInfo;
use AliAslani\Scramble\Support\Type\AbstractType;
use AliAslani\Scramble\Support\Type\ArrayItemType_;
use AliAslani\Scramble\Support\Type\ArrayType;
use AliAslani\Scramble\Support\Type\BooleanType;
use AliAslani\Scramble\Support\Type\Contracts\LiteralString;
use AliAslani\Scramble\Support\Type\FloatType;
use AliAslani\Scramble\Support\Type\Generic;
use AliAslani\Scramble\Support\Type\IntegerType;
use AliAslani\Scramble\Support\Type\KeyedArrayType;
use AliAslani\Scramble\Support\Type\Literal\LiteralStringType;
use AliAslani\Scramble\Support\Type\NullType;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Reference\MethodCallReferenceType;
use AliAslani\Scramble\Support\Type\Reference\StaticMethodCallReferenceType;
use AliAslani\Scramble\Support\Type\StringType;
use AliAslani\Scramble\Support\Type\TemplateType;
use AliAslani\Scramble\Support\Type\Type;
use AliAslani\Scramble\Support\Type\TypeWalker;
use AliAslani\Scramble\Support\Type\Union;
use AliAslani\Scramble\Support\Type\UnknownType;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use ReflectionClass;
use Throwable;

class ModelExtension implements MethodReturnTypeExtension, PropertyTypeExtension, StaticMethodReturnTypeExtension
{
    use ExtractsLiteralArrayKeys;

    private static $cache;

    public function shouldHandle(ObjectType|string $type): bool
    {
        if (is_string($type)) {
            return is_a($type, Model::class, true);
        }

        return $type->isInstanceOf(Model::class);
    }

    public function hasProperty(ObjectType $type, string $name)
    {
        $info = $this->getModelInfo($type);

        return $info->get('attributes')->has($name) || $info->get('relations')->has($name);
    }

    public function getPropertyType(PropertyFetchEvent $event): ?Type
    {
        $propertyType = $event->getDefinition()
            ?->getPropertyDefinition($event->getName())
            ?->type;

        if ($propertyType?->getAttribute('source') === 'phpDoc') {
            return $propertyType;
        }

        if (! $this->hasProperty($event->getInstance(), $event->getName())) {
            return null;
        }

        $info = $this->getModelInfo($event->getInstance());

        if ($attribute = $info->get('attributes')->get($event->getName())) {
            $baseType = $this->getAttributeTypeFromEloquentCasts($attribute['cast'] ?? '', $event->scope)
                ?? $this->getAttributeTypeFromDbColumnType($attribute['type'], $attribute['driver'])
                ?? new UnknownType("Virtual attribute ({$attribute['name']}) type inference not supported.");

            if ($attribute['nullable']) {
                return Union::wrap([$baseType, new NullType]);
            }

            return $baseType;
        }

        if ($relation = $info->get('relations')->get($event->getName())) {
            return $this->getRelationType($relation);
        }

        throw new \LogicException('Should not happen');
    }

    /**
     * MySQL/MariaDB decimal is mapped to a string by PDO.
     * Floating point numbers and decimals are all mapped to strings when using the pgsql driver.
     */
    private function getAttributeTypeFromDbColumnType(?string $columnType, ?string $dbDriverName): ?AbstractType
    {
        if ($columnType === null) {
            return null;
        }

        $typeName = str($columnType)
            ->before(' ') // strip modifiers from a type name such as `bigint unsigned`
            ->before('(') // strip the length from a type name such as `tinyint(4)`
            ->toString();

        if (in_array($typeName, ['int', 'integer', 'tinyint', 'smallint', 'mediumint', 'bigint'])) {
            return new IntegerType;
        }

        if ($dbDriverName === 'sqlite' && in_array($typeName, ['float', 'double', 'decimal'])) {
            return new FloatType;
        }

        if (in_array($dbDriverName, ['mysql', 'mariadb']) && in_array($typeName, ['float', 'double'])) {
            return new FloatType;
        }

        return new StringType;
    }

    private function getAttributeTypeFromEloquentCasts(string $cast, Scope $scope): ?Type
    {
        if ($cast && enum_exists($cast)) {
            return new ObjectType($cast);
        }

        $castAsType = Str::before($cast, ':');
        if ($castAsType === '') {
            return null;
        }

        $castAsParameters = str($cast)->after("{$castAsType}:")->explode(',');

        if (Str::startsWith($cast, 'encrypted:')) {
            $castAsType = $castAsParameters->first(); // array, collection, json, object

            if (! is_string($castAsType)) {
                return null;
            }
        }

        return match ($castAsType) {
            'array', 'json' => new ArrayType,
            'real', 'float', 'double' => new FloatType,
            'int', 'integer', 'timestamp' => new IntegerType,
            'bool', 'boolean' => new BooleanType,
            'string', 'decimal' => new StringType,
            'object' => new ObjectType('\stdClass'),
            'collection' => new ObjectType(Collection::class),
            'Illuminate\Database\Eloquent\Casts\AsEnumCollection' => new Generic(Collection::class, [
                new IntegerType, // @todo array-key
                new TemplateType($castAsParameters->first()),
            ]),
            'date', 'datetime', 'custom_datetime' => $this->addDateFormatForCast(new ObjectType(Carbon::class), $castAsParameters),
            'immutable_date', 'immutable_datetime', 'immutable_custom_datetime' => $this->addDateFormatForCast(new ObjectType(CarbonImmutable::class), $castAsParameters),
            default => $this->getAttributeTypeFromCustomCast($castAsType, $scope),
        };
    }

    private function getAttributeTypeFromCustomCast(string $cast, Scope $scope): ?Type
    {
        $returnType = $scope->index
            ->getClass($cast)
            ?->getMethod('get')
            ?->getReturnType();

        return $returnType?->clone();
    }

    /**
     * @param  Collection<int, string>  $castAsParameters
     */
    private function addDateFormatForCast(ObjectType $type, Collection $castAsParameters): ObjectType
    {
        $format = match ($castAsParameters->first()) {
            'Y-m-d' => 'date',
            default => null,
        };

        if ($format) {
            $type->setAttribute('format', $format);
        }

        return $type;
    }

    private function getRelationType(array $relation): Type
    {
        if ($isManyRelation = Str::contains($relation['type'], 'Many')) {
            return ModelCollectionTypeResolver::resolve(new ObjectType($relation['related']));
        }

        $relatedModelType = new ObjectType($relation['related']);

        return ($relation['nullable'] ?? false)
            ? Union::wrap([$relatedModelType, new NullType])
            : $relatedModelType;
    }

    protected function getToArrayMethodReturnType(MethodCallEvent $event): ?Type
    {
        if ($this->getRealToArrayMethodDefinitionClassName($event) !== Model::class) {
            return null;
        }

        $info = $this->getModelInfo($event->getInstance());

        /** @var Model|null $instance */
        $instance = $info->get('instance');
        if (! $instance) {
            return null;
        }

        $arrayableAttributesTypes = $info->get('attributes', collect())
            ->when($instance->getVisible(), fn ($c, $visible) => $c->only($visible))
            ->when($instance->getHidden(), fn ($c, $visible) => $c->except($visible))
            ->filter(fn ($attr) => $attr['appended'] !== false)
            ->map(function ($_, $name) use ($event) {
                $propertyType = $event->getInstance()->getPropertyType($name);

                (new TypeWalker)->replace($propertyType, function (Type $t) {
                    return ($t->isInstanceOf(Carbon::class) || $t->isInstanceOf(CarbonImmutable::class))
                        ? tap(new StringType, fn ($type) => $type->setAttribute('format', $t->getAttribute('format') ?? 'date-time'))
                        : null;
                });

                return $propertyType;
            });

        $arrayableRelationsTypes = $info->get('relations', collect())
            ->only($this->getProtectedValue($instance, 'with'))
            ->when($instance->getVisible(), fn ($c, $visible) => $c->only($visible))
            ->when($instance->getHidden(), fn ($c, $visible) => $c->except($visible))
            ->map(function ($_, $name) use ($event) {
                return $event->getInstance()->getPropertyType($name);
            });

        return new KeyedArrayType([
            ...$arrayableAttributesTypes->map(fn ($type, $name) => new ArrayItemType_($name, $type))->values()->all(),
            ...$arrayableRelationsTypes->map(fn ($type, $name) => new ArrayItemType_($name, $type, isOptional: true))->values()->all(),
        ]);
    }

    protected function getGetOriginalMethodReturnType(MethodCallEvent $event): ?Type
    {
        $key = $event->getArg('key', 0);

        if (! $key instanceof LiteralStringType) {
            return null;
        }

        return $this->getPropertyType(
            new PropertyFetchEvent($event->getInstance(), $key->value, $event->scope)
        );
    }

    protected function getOnlyMethodReturnType(MethodCallEvent $event): ?Type
    {
        if ($this->getRealHasAttributesMethodDefinitionClassName($event, 'only') !== Model::class) {
            return null;
        }

        $keyTypes = $this->extractKeyTypesFromEvent($event, 'attributes', 0);

        if ($keyTypes === null) {
            return null;
        }

        $items = [];

        foreach ($keyTypes as $keyType) {
            if (! $literalKey = $this->getLiteralKey($keyType)) {
                return null;
            }

            $propertyType = $this->getPropertyType(
                new PropertyFetchEvent($event->getInstance(), (string) $literalKey, $event->scope),
            );

            if (! $propertyType) {
                return null;
            }

            $items[] = new ArrayItemType_(
                key: $literalKey,
                value: $propertyType,
            );
        }

        return new KeyedArrayType($items);
    }

    protected function getExceptMethodReturnType(MethodCallEvent $event): ?Type
    {
        if ($this->getRealHasAttributesMethodDefinitionClassName($event, 'except') !== Model::class) {
            return null;
        }

        $keyTypes = $this->extractKeyTypesFromEvent($event, 'attributes', 0);

        if ($keyTypes === null) {
            return null;
        }

        if (! $attributesType = $this->getModelAttributesArrayType($event)) {
            return null;
        }

        return $this->unsetKeysFromType($attributesType, $keyTypes);
    }

    protected function getModelAttributesArrayType(MethodCallEvent $event): ?KeyedArrayType
    {
        $items = $this->getModelInfo($event->getInstance())
            ->get('attributes', collect())
            ->map(function ($_, $name) use ($event) {
                $propertyType = $this->getPropertyType(
                    new PropertyFetchEvent($event->getInstance(), $name, $event->scope),
                );

                if (! $propertyType) {
                    return null;
                }

                return new ArrayItemType_($name, $propertyType);
            })
            ->filter()
            ->values()
            ->all();

        if (! count($items)) {
            return null;
        }

        return new KeyedArrayType($items);
    }

    public function getMethodReturnType(MethodCallEvent $event): ?Type
    {
        return match ($event->getName()) {
            'toArray' => $this->getToArrayMethodReturnType($event),
            'getOriginal' => $this->getGetOriginalMethodReturnType($event),
            'only' => $this->getOnlyMethodReturnType($event),
            'except' => $this->getExceptMethodReturnType($event),
            'resolveResourceFromAttribute' => $this->getResolveResourceFromAttributeMethodReturnType($event),
            'guessResource' => $this->getGuessResourceMethodReturnType($event),
            'toResource' => $this->getToResourceMethodReturnType($event),
            default => $this->maybeProxyMethodCallToBuilder($event),
        };
    }

    protected function getToResourceMethodReturnType(MethodCallEvent $event): ?Type
    {
        $resourceClassArg = $event->getArg('resourceClass', 0);

        if ($resourceClassArg instanceof LiteralString) {
            return $this->makeResource($resourceClassArg->getValue(), $event->getInstance());
        }

        return $this->getGuessResourceMethodReturnType($event);
    }

    protected function makeResource(string $resourceClass, ObjectType $model): ?ObjectType
    {
        $resource = ReferenceTypeResolver::getInstance()
            ->resolve(
                new GlobalScope,
                new StaticMethodCallReferenceType($resourceClass, 'make', [$model])
            );

        if (! $resource instanceof ObjectType) {
            return null;
        }

        return $resource;
    }

    protected function getGuessResourceMethodReturnType(MethodCallEvent $event): ?Type
    {
        $resourceClass = $this->resolveResourceFromAttribute($event->getInstance()->name);

        if (is_string($resourceClass) && class_exists($resourceClass)) {
            return $this->makeResource($resourceClass, $event->getInstance());
        }

        try {
            /** @var array<string> $candidates */
            $candidates = $event->getInstance()->name::guessResourceName();
            foreach ($candidates as $candidate) {
                if (is_string($candidate) && class_exists($candidate)) { // @phpstan-ignore function.alreadyNarrowedType
                    return $this->makeResource($candidate, $event->getInstance());
                }
            }
        } catch (\Throwable) {
        }

        return null;
    }

    protected function getResolveResourceFromAttributeMethodReturnType(MethodCallEvent $event): Type
    {
        $result = $this->resolveResourceFromAttribute($event->getInstance()->name);

        return $result ? new LiteralStringType($result) : new NullType;
    }

    protected function resolveResourceFromAttribute(string $modelClassName): ?string
    {
        if (! class_exists(UseResource::class)) {
            return null;
        }

        if (! class_exists($modelClassName)) {
            return null;
        }

        $attributes = (new ReflectionClass($modelClassName))->getAttributes(UseResource::class);

        return $attributes !== []
            ? $attributes[0]->newInstance()->class
            : null;
    }

    public function getStaticMethodReturnType(StaticMethodCallEvent $event): ?Type
    {
        return match ($event->name) {
            'all' => ModelCollectionTypeResolver::resolve(new ObjectType($event->callee)),
            default => $this->maybeProxyMethodCallToBuilder($event),
        };
    }

    private function maybeProxyMethodCallToBuilder(MethodCallEvent|StaticMethodCallEvent $event): ?Type
    {
        if (! $definition = $event->getDefinition()) {
            return null;
        }

        if ($definition->hasMethodDefinition($event->getName())) {
            return null;
        }

        $referenceCall = new MethodCallReferenceType(
            new Generic(Builder::class, [new ObjectType($definition->name)]),
            $event->getName(),
            $event->arguments instanceof AutoResolvingArgumentTypeBag ? $event->arguments->allUnresolved() : $event->arguments->all(),
        );

        return ReferenceTypeResolver::getInstance()->resolve($event->scope, $referenceCall);
    }

    private function getModelInfo(ObjectType $type)
    {
        return static::$cache[$type->name] ??= (new ModelInfo($type->name))->handle();
    }

    private function getProtectedValue($obj, $name)
    {
        $array = (array) $obj;
        $prefix = chr(0).'*'.chr(0);

        return $array[$prefix.$name];
    }

    /**
     * Due to vendor classes being not analyzed for now, we may have a situation when defining class name in event is not
     * truly represents the location of the method. But we want to make sure to get it right.
     */
    private function getRealToArrayMethodDefinitionClassName(MethodCallEvent $event)
    {
        return $this->getRealHasAttributesMethodDefinitionClassName($event, 'toArray');
    }

    private function getRealHasAttributesMethodDefinitionClassName(MethodCallEvent $event, string $method): ?string
    {
        $className = $event->methodDefiningClassName ?: $event->getInstance()->name;

        try {
            $reflectionMethod = new \ReflectionMethod($className, $method);

            return $reflectionMethod->getDeclaringClass()->getName();
        } catch (Throwable) {
        }

        return $event->methodDefiningClassName;
    }
}
