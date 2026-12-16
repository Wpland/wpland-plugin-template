<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation;

use WPLand\Core\Foundation\Application;
use WPLand\Core\Foundation\ServiceProvider;
use WPLand\Core\Foundation\DeferrableProvider;
use WPLand\Core\Support\Validation\Contracts\MessageProvider;

final class ValidationServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public static function provides(): array
    {
        return [MessageProvider::class, RuleRegistry::class, ValidatorFactory::class];
    }

    public function register(): void
    {
        if (!$this->app->has(MessageProvider::class)) {
            $this->singleton(MessageProvider::class, static fn () => new WordPressMessageProvider());
        }
        $this->singleton(RuleRegistry::class, static fn () => RuleRegistry::defaults());
        $this->singleton(ValidatorFactory::class, static fn (Application $app) => new ValidatorFactory(
            $app->get(RuleRegistry::class),
            $app->get(MessageProvider::class)
        ));
    }
}
