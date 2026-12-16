<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\Authorization;

use WPLand\Core\Http\API\Contracts\Permission;

final class PublicAccess implements Permission
{
    public function check(\WP_REST_Request $request): bool
    {
        return true;
    }
}
