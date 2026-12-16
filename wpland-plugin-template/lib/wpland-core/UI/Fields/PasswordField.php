<?php

declare(strict_types=1);

namespace WPLand\Core\UI\Fields;

defined('ABSPATH') || exit;

final class PasswordField extends Field
{
    protected string $type = 'password';

    public function validate($value): ?string
    {
        if ($value !== null && !is_string($value)) {
            return __('Invalid field value.', WPLAND_CORE);
        }
        return $this->isRequired() && ($value === null || $value === '')
            ? __('This field is required.', WPLAND_CORE) : null;
    }

    public function sanitize($value): string
    {
        return $value ?? '';
    }
}
