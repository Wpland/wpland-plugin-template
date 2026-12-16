<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\Authorization;

use WPLand\Core\Http\API\Contracts\Permission;

final class Capability implements Permission
{
    public function __construct(private string $capability)
    {
        if (trim($capability) === '') {
            throw new \InvalidArgumentException(__('Invalid API permission configuration.', WPLAND_CORE));
        }
    }

    public function check(\WP_REST_Request $request): bool|\WP_Error
    {
        return current_user_can($this->capability)
            ? true
            : new \WP_Error('wpland_core_api_forbidden', __('API access denied.', WPLAND_CORE), ['status' => 403]);
    }
}
