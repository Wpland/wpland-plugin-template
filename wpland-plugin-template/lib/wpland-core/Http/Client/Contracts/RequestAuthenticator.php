<?php

declare(strict_types=1);

namespace WPLand\Core\Http\Client\Contracts;

use WPLand\Core\Http\Client\HttpRequest;

interface RequestAuthenticator
{
    public function authenticate(HttpRequest $request): HttpRequest;
}
