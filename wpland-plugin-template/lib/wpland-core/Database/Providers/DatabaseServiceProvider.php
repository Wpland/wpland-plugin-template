<?php

declare(strict_types=1);

namespace WPLand\Core\Database\Providers;

use WPLand\Core\Foundation\ServiceProvider;
use WPLand\Core\Foundation\Application;
use WPLand\Core\Database\DatabaseManager;
use WPLand\Core\Database\DatabaseRegistry;
use WPLand\Core\Database\Connection\ConnectionInterface;
use WPLand\Core\Database\Schema\Builder;
use WPLand\Core\Database\Pagination\WordPressResolvers;

final class DatabaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->singleton(ConnectionInterface::class, static fn () => DatabaseRegistry::wordpressAdapter());
        $this->singleton(DatabaseManager::class, static fn (Application $app) => new DatabaseManager($app->get(ConnectionInterface::class)));
        $this->singleton(Builder::class, static fn (Application $app) => $app->get(DatabaseManager::class)->connection('wordpress')->getSchemaBuilder());
        $app = $this->app;
        DatabaseRegistry::register(
            (string) $app->config('name'),
            (string) $app->config('namespace'),
            static fn () => $app->get(DatabaseManager::class)
        );
        WordPressResolvers::register();
    }
}
