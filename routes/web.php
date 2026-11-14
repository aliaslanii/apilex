<?php

use AliAslani\Apilex\Apilex;

Apilex::registerUiRoute(path: 'docs/api')->name('apilex.docs.ui');

Apilex::registerJsonSpecificationRoute(path: 'docs/api.json')->name('apilex.docs.document');
