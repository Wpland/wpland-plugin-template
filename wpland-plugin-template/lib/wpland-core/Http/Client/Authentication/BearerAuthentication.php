<?php

declare(strict_types=1);

namespace WPLand\Core\Http\Client\Authentication;

use WPLand\Core\Http\Client\Contracts\RequestAuthenticator;
use WPLand\Core\Http\Client\HttpRequest;

final class BearerAuthentication implements RequestAuthenticator
{
    public function __construct(private string $token)
    {
        if ($token === '' || preg_match('/[\x00-\x20\x7F]/', $token)) {
            throw new \InvalidArgumentException(__('Invalid HTTP bearer token.', WPLAND_CORE));
        }
    }

    public function authenticate(HttpRequest $request): HttpRequest
    {
        return $request->withHeaders(['Authorization' => 'Bearer ' . $this->token]);
    }
}
