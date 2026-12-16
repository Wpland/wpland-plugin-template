<?php

declare(strict_types=1);

namespace WPLand\Core\Http\Client;

use WPLand\Core\Http\Client\Contracts\HttpClient;
use WPLand\Core\Http\Client\Contracts\RequestAuthenticator;

final class AuthenticatedHttpClient implements HttpClient
{
    public function __construct(private HttpClient $client, private RequestAuthenticator $authenticator)
    {
    }

    public function send(HttpRequest $request): HttpResponse
    {
        return $this->client->send($this->authenticator->authenticate($request));
    }
}
