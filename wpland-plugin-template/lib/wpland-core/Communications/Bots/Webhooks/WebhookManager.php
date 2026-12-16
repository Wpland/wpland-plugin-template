<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Webhooks;

use WPLand\Core\Communications\Bots\Contracts\BotAPIClient;
use WPLand\Core\Communications\Bots\Enums\BotErrorReason;
use WPLand\Core\Communications\Bots\Exceptions\BotAPIException;
use WPLand\Core\Webhooks\PublicCallbackUrl;

class WebhookManager
{
    public function __construct(
        private BotAPIClient $api,
        private array $allowedPorts,
        private bool $requiresSecret = false
    ) {
    }

    public function status(string $token, string $callbackUrl, string $baseUrl = ''): array
    {
        $info = $this->api->call($token, 'getWebhookInfo', [], $baseUrl);
        if (!is_array($info) || !is_string($info['url'] ?? null)) {
            throw new BotAPIException(
                BotErrorReason::InvalidStatus,
                __('The bot service returned an invalid webhook status.', WPLAND_CORE)
            );
        }
        return [
            'registered' => $callbackUrl !== '' && hash_equals($callbackUrl, $info['url']),
            'hasWebhook' => $info['url'] !== '',
        ];
    }

    public function register(
        string $token,
        string $callbackUrl,
        ?string $secret = null,
        string $baseUrl = ''
    ): void {
        PublicCallbackUrl::assertValid($callbackUrl, $this->allowedPorts);
        $parameters = ['url' => $callbackUrl];
        if ($this->requiresSecret) {
            if (!is_string($secret) || !preg_match('/^[A-Za-z0-9_-]{1,256}$/D', $secret)) {
                throw new \InvalidArgumentException(__('Invalid webhook secret.', WPLAND_CORE));
            }
            $parameters['secret_token'] = $secret;
        }
        if ($this->api->call($token, 'setWebhook', $parameters, $baseUrl) !== true) {
            throw new BotAPIException(
                BotErrorReason::RegistrationFailed,
                __('The bot service did not confirm webhook registration.', WPLAND_CORE)
            );
        }
    }

    public function delete(string $token, string $baseUrl = ''): void
    {
        if ($this->api->call($token, 'deleteWebhook', [], $baseUrl) !== true) {
            throw new BotAPIException(
                BotErrorReason::RemovalFailed,
                __('The bot service did not confirm webhook removal.', WPLAND_CORE)
            );
        }
    }
}
