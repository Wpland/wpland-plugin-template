<?php

declare(strict_types=1);

namespace WPLand\Core\Http\Client\Contracts;

use WPLand\Core\Http\Client\HttpRequest;
use WPLand\Core\Http\Client\HttpResponse;

interface HttpClient
{
    public function send(HttpRequest $request): HttpResponse;
}
