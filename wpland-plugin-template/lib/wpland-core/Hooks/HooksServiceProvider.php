<?php

declare(strict_types=1);

namespace WPLand\Core\Hooks;

use WPLand\Core\Foundation\ServiceProvider;

final class HooksServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        (new HookLoader($this->app))->register();
    }
}
