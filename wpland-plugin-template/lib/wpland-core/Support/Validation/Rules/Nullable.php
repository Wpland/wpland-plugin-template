<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Rules;

use WPLand\Core\Support\Validation\Attribute;
use WPLand\Core\Support\Validation\Contracts\Rule;
use WPLand\Core\Support\Validation\RuleViolation;
use WPLand\Core\Support\Validation\ValidationContext;

final class Nullable implements Rule
{
    public function name(): string
    {
        return 'nullable';
    }
    public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation
    {
        return null;
    }
}
