<?php

declare(strict_types=1);

namespace WPLand\Core\UI\Authorization;

use WPLand\Core\UI\Pages\PageRegistry;
use WPLand\Core\Http\API\Contracts\Permission;
use WP_Error;
use WP_REST_Request;

final class ViewPages implements Permission
{
    public function __construct(private PageRegistry $pages)
    {
    }

    public function check(WP_REST_Request $request): bool|WP_Error
    {
        return is_user_logged_in() && $this->pages->visible() !== []
            ? true
            : new WP_Error('wpland_core_api_forbidden', __('API access denied.', WPLAND_CORE), ['status' => 403]);
    }
}
