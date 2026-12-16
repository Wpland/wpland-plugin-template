<?php

declare(strict_types=1);

namespace WPLand\Core\Webhooks;

use WPLand\Core\Http\Client\Validation\PublicHttpsUrl;

final class PublicCallbackUrl
{
    public static function assertValid(string $url, array $allowedPorts = [443]): void
    {
        PublicHttpsUrl::assertValid($url, $allowedPorts);
    }
}
