<?php

namespace AliAslani\Apilex\Contracts;

use AliAslani\Apilex\OpenApiContext;
use AliAslani\Apilex\Support\Generator\OpenApi;

interface DocumentTransformer
{
    public function handle(OpenApi $document, OpenApiContext $context);
}
