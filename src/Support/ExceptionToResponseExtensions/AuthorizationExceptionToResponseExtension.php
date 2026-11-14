<?php

namespace AliAslani\Apilex\Support\ExceptionToResponseExtensions;

use AliAslani\Apilex\Extensions\ExceptionToResponseExtension;
use AliAslani\Apilex\Support\Generator\Reference;
use AliAslani\Apilex\Support\Generator\Response;
use AliAslani\Apilex\Support\Generator\Schema;
use AliAslani\Apilex\Support\Generator\Types as OpenApiTypes;
use AliAslani\Apilex\Support\Type\ObjectType;
use AliAslani\Apilex\Support\Type\Type;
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
