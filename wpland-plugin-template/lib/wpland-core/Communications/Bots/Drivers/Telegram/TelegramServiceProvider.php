<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Drivers\Telegram;

use WPLand\Core\Foundation\Application;
use WPLand\Core\Foundation\ServiceProvider;
use WPLand\Core\Foundation\DeferrableProvider;
use WPLand\Core\Http\Client\Contracts\HttpClient;
use WPLand\Core\Http\Client\WordPressHttpClient;

final class TelegramServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public static function provides(): array
    {
        return [TelegramAPIClient::class, TelegramWebhookManager::class];
    }

    public function register(): void
    {
        $this->singleton(HttpClient::class, static fn () => new WordPressHttpClient());
        $this->singleton(TelegramAPIClient::class, static fn (Application $app) =>
            new TelegramAPIClient($app->get(HttpClient::class)));
        $this->singleton(TelegramWebhookManager::class, static fn (Application $app) =>
            new TelegramWebhookManager($app->get(TelegramAPIClient::class)));
    }
}
