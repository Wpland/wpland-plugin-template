<?php

declare(strict_types=1);

namespace WPLand\Core\Cron;

use WPLand\Core\Foundation\Application;
use WPLand\Core\Foundation\ServiceProvider;

final class CronServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->singleton(CronScheduler::class, static fn (Application $app) =>
            new CronScheduler((string) $app->config('name')));
    }

    public function boot(): void
    {
        $scheduler = $this->app->get(CronScheduler::class);
        foreach ([
            CronScheduler::SIX_TIMES_PER_MINUTE => __('6 times per minute', 'wpland-core'),
            CronScheduler::THREE_TIMES_PER_MINUTE => __('3 times per minute', 'wpland-core'),
            CronScheduler::ONCE_PER_MINUTE => __('Once per minute', 'wpland-core'),
            CronScheduler::TWELVE_TIMES_PER_HOUR => __('12 times per hour', 'wpland-core'),
            CronScheduler::SIX_TIMES_PER_HOUR => __('6 times per hour', 'wpland-core'),
            CronScheduler::FOUR_TIMES_PER_HOUR => __('4 times per hour', 'wpland-core'),
            CronScheduler::TWICE_PER_HOUR => __('Twice per hour', 'wpland-core'),
            CronScheduler::ONCE_PER_HOUR => __('Once per hour', 'wpland-core'),
            CronScheduler::SIX_TIMES_PER_DAY => __('6 times per day', 'wpland-core'),
            CronScheduler::THREE_TIMES_PER_DAY => __('3 times per day', 'wpland-core'),
            CronScheduler::TWICE_PER_DAY => __('Twice per day', 'wpland-core'),
            CronScheduler::ONCE_PER_DAY => __('Once per day', 'wpland-core'),
            CronScheduler::TWICE_PER_WEEK => __('Twice per week', 'wpland-core'),
            CronScheduler::ONCE_PER_WEEK => __('Once per week', 'wpland-core'),
            CronScheduler::THREE_TIMES_PER_MONTH => __('3 times per month (every 10 days)', 'wpland-core'),
            CronScheduler::TWICE_PER_MONTH => __('Twice per month (every 15 days)', 'wpland-core'),
            CronScheduler::ONCE_PER_MONTH => __('Once per month (30 days)', 'wpland-core'),
        ] as $seconds => $label) {
            $scheduler->interval($seconds, $label);
        }
        $path = (string) $this->app->config('path', '');
        if ($path !== '') {
            (new CronLoader())->load(rtrim($path, '/\\') . '/crons', $scheduler, $this->app);
        }
    }
}
