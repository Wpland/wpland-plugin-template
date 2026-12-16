<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\Requests;

use WPLand\Core\Support\Validation\ValidationResult;
use WPLand\Core\Support\Validation\ValidatorFactory;

final class RequestValidator
{
    public function __construct(private ValidatorFactory $factory)
    {
    }

    public function validate(
        \WP_REST_Request $request,
        RequestSource $source,
        array $rules,
        array $messages = [],
        array $attributes = []
    ): ValidationResult|\WP_Error {
        $input = $source->read($request);
        if ($input instanceof \WP_Error) {
            return $input;
        }
        return $this->factory->make($input, $rules, $messages, $attributes)->validate();
    }
}
