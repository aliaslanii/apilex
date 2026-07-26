<?php

namespace AliAslani\Scramble\Support\ExceptionToResponseExtensions;

use AliAslani\Scramble\Extensions\ExceptionToResponseExtension;
use AliAslani\Scramble\Support\Generator\Reference;
use AliAslani\Scramble\Support\Generator\Response;
use AliAslani\Scramble\Support\Generator\Schema;
use AliAslani\Scramble\Support\Generator\Types as OpenApiTypes;
use AliAslani\Scramble\Support\Type\ObjectType;
use AliAslani\Scramble\Support\Type\Type;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;

class AuthorizationExceptionToResponseExtension extends ExceptionToResponseExtension
{
    public function shouldHandle(Type $type)
    {
        return $type instanceof ObjectType
            && $type->isInstanceOf(AuthorizationException::class);
    }

    public function toResponse(Type $type)
    {
        $validationResponseBodyType = (new OpenApiTypes\ObjectType)
            ->addProperty(
                'message',
                (new OpenApiTypes\StringType)
                    ->setDescription('Error overview.')
            )
            ->setRequired(['message']);

        return Response::make(403)
            ->setDescription('Authorization error')
            ->setContent(
                'application/json',
                Schema::fromType($validationResponseBodyType),
            );
    }

    public function reference(ObjectType $type)
    {
        return new Reference('responses', Str::start($type->name, '\\'), $this->components);
    }
}
