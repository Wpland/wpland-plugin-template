<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\Contracts;

use WPLand\Core\Http\API\Authentication\AuthContext;

interface Permission
{
    /**
     * Return true or an authenticated identity on success, false or WP_Error on denial.
     * Policies must not mutate request identity; exceptions indicate internal failures.
     */
    public function check(\WP_REST_Request $request): bool|AuthContext|\WP_Error;
}
