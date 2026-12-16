<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Webhooks;

final class WebhookPayload
{
    public static function decode(string $body, int $maxBytes = 1048576): array
    {
        if (strlen($body) > $maxBytes) {
            throw new \DomainException(__('Webhook payload too large.', WPLAND_CORE), 413);
        }
        $update = json_decode($body, true);
        if (!is_array($update) || !isset($update['update_id']) || !is_int($update['update_id'])) {
            throw new \DomainException(__('Invalid bot update.', WPLAND_CORE), 400);
        }
        return $update;
    }
}
