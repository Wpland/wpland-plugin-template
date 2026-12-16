<?php

declare(strict_types=1);

namespace WPLand\Core\Foundation\Bootstrap;

use WPLand\Core\Foundation\Application;
use WPLand\Core\Hooks\HooksServiceProvider;
use WPLand\Core\Http\API\APIServiceProvider;
use WPLand\Core\Admin\AdminServiceProvider;
use WPLand\Core\Cron\CronServiceProvider;
use WPLand\Core\Database\Providers\DatabaseServiceProvider;
use WPLand\Core\Database\Providers\MigrationServiceProvider;

final class DefaultProviders
{
    /** @return list<class-string<\WPLand\Core\Foundation\ServiceProvider>> */
    public function forApplication(Application $app): array
    {
        $features = $app->config('features', []);
        $providers = [];
        if ($features['database'] ?? true) {
            $providers[] = DatabaseServiceProvider::class;
            if ($features['migrations'] ?? true) {
                $providers[] = MigrationServiceProvider::class;
            }
        } elseif ($features['migrations'] ?? false) {
            throw new \LogicException('Migrations require the database feature.');
        }
        if ($features['cron'] ?? true) {
            $providers[] = CronServiceProvider::class;
        }
        if ($features['api'] ?? true) {
            $providers[] = APIServiceProvider::class;
        }
        if ($features['admin'] ?? ($app->config('admin') !== null)) {
            $providers[] = AdminServiceProvider::class;
        }
        if ($features['hooks'] ?? true) {
            $providers[] = HooksServiceProvider::class;
        }
        return $providers;
    }
}
