<?php

namespace AliAslani\Scramble\Contracts;

use AliAslani\Scramble\OpenApiContext;
use AliAslani\Scramble\Support\Generator\OpenApi;

interface DocumentTransformer
{
    public function handle(OpenApi $document, OpenApiContext $context);
}
