<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Rules;

use WPLand\Core\Support\Phone\PhoneNumber;
use WPLand\Core\Support\Validation\Attribute;
use WPLand\Core\Support\Validation\Contracts\Rule;
use WPLand\Core\Support\Validation\RuleViolation;
use WPLand\Core\Support\Validation\ValidationContext;

final class E164 implements Rule
{
    public function name(): string
    {
        return 'e164';
    }

    public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation
    {
        return is_string($attribute->value) && PhoneNumber::normalize($attribute->value) !== null
            ? null : new RuleViolation($this->name());
    }
}
