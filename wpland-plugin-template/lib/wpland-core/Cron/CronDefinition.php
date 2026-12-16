<?php

declare(strict_types=1);

namespace WPLand\Core\Cron;

use WPLand\Core\Foundation\Application;

interface CronDefinition
{
    public function register(CronScheduler $scheduler, Application $app): void;
}
