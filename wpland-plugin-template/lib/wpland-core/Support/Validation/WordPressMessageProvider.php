<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation;

use WPLand\Core\Support\Validation\Contracts\MessageProvider;

final class WordPressMessageProvider implements MessageProvider
{
    public function message(string $rule): string
    {
        return match ($rule) {
            'required' => __('The :attribute field is required.', WPLAND_CORE),
            'required_if' => __('The :attribute field is required when :other is :value.', WPLAND_CORE),
            'string' => __('The :attribute field must be a string.', WPLAND_CORE),
            'integer' => __('The :attribute field must be an integer.', WPLAND_CORE),
            'numeric' => __('The :attribute field must be numeric.', WPLAND_CORE),
            'boolean' => __('The :attribute field must be true or false.', WPLAND_CORE),
            'array' => __('The :attribute field must be an array.', WPLAND_CORE),
            'array_keys' => __('The :attribute field may contain only these keys: :keys.', WPLAND_CORE),
            'email' => __('The :attribute field must be a valid email address.', WPLAND_CORE),
            'url' => __('The :attribute field must be a valid URL.', WPLAND_CORE),
            'uuid' => __('The :attribute field must be a valid UUID.', WPLAND_CORE),
            'min' => __('The :attribute field must be at least :min.', WPLAND_CORE),
            'max' => __('The :attribute field must not be greater than :max.', WPLAND_CORE),
            'in' => __('The selected :attribute is invalid.', WPLAND_CORE),
            'not_in' => __('The selected :attribute is invalid.', WPLAND_CORE),
            'same' => __('The :attribute field must match :other.', WPLAND_CORE),
            'confirmed' => __('The :attribute confirmation does not match.', WPLAND_CORE),
            'regex' => __('The :attribute field format is invalid.', WPLAND_CORE),
            'e164' => __('The :attribute field must be a valid E.164 phone number.', WPLAND_CORE),
            default => __('The :attribute field is invalid.', WPLAND_CORE),
        };
    }
}
