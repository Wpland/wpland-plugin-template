<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\Authorization;

use WPLand\Core\Http\API\Contracts\Permission;
use WPLand\Core\Http\API\Authentication\AuthContext;
use WPLand\Core\Foundation\Application;

final class LazyPermission implements Permission
{
    public function __construct(private Application $app, private string $service)
    {
    }

    public function check(\WP_REST_Request $request): bool|AuthContext|\WP_Error
    {
        $permission = $this->app->get($this->service);
        if (!$permission instanceof Permission) {
            throw new \LogicException(__('Invalid API permission service.', WPLAND_CORE));
        }
        return $permission->check($request);
    }
}
