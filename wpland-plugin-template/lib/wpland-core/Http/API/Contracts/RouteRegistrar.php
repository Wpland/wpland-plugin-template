<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\Contracts;

use WPLand\Core\Http\API\Routing\Route;

interface RouteRegistrar
{
    /** @param list<Route> $routes */
    public function assertAvailable(array $routes): void;

    public function register(Route $route): void;
}
