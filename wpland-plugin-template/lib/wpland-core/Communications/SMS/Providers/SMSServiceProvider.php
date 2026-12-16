<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Providers;

use WPLand\Core\Communications\SMS\Sending\SMSManager;
use WPLand\Core\Communications\SMS\Gateways\GatewayRegistry;
use WPLand\Core\Foundation\Application;
use WPLand\Core\Foundation\ServiceProvider;
use WPLand\Core\Foundation\DeferrableProvider;
use WPLand\Core\Http\Client\Contracts\HttpClient;
use WPLand\Core\Http\Client\WordPressHttpClient;

final class SMSServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public static function provides(): array
    {
        return [GatewayRegistry::class, SMSManager::class];
    }

    public function register(): void
    {
        $this->singleton(HttpClient::class, static fn () => new WordPressHttpClient());
        $this->singleton(GatewayRegistry::class, static fn () => GatewayRegistry::defaults());
        $this->singleton(SMSManager::class, static fn (Application $app) =>
            new SMSManager($app->get(GatewayRegistry::class), $app->get(HttpClient::class)));
    }
}
