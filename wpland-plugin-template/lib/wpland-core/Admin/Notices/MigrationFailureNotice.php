<?php

declare(strict_types=1);

namespace WPLand\Core\Admin\Notices;

use WPLand\Core\UI\Contracts\StartupNotice;
use WPLand\Core\Database\Migrations\AutomaticMigrator;
use WPLand\Core\Foundation\Application;

final class MigrationFailureNotice implements StartupNotice
{
    public function __construct(private Application $app)
    {
    }

    public function notice(): ?array
    {
        if (!current_user_can('manage_options') || !$this->app->bound(AutomaticMigrator::class)) {
            return null;
        }
        // Do not activate an unavailable or deferred migration provider for rendering.
        $failure = $this->app->get(AutomaticMigrator::class)->failure();
        return $failure === null ? null : ['type' => 'error', 'messages' => [sprintf(
            __('Database migrations could not complete. Tracking ID: %s', WPLAND_CORE),
            $failure->correlationId
        )]];
    }
}
