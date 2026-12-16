<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Rules;

use WPLand\Core\Support\Validation\Attribute;
use WPLand\Core\Support\Validation\Contracts\Rule;
use WPLand\Core\Support\Validation\RuleViolation;
use WPLand\Core\Support\Validation\ValidationContext;

final class Regex implements Rule
{
    public function __construct(private string $pattern)
    {
        if ($pattern === '' || @preg_match($pattern, '') === false) {
            throw new \InvalidArgumentException(__('Invalid validation regular expression.', WPLAND_CORE));
        }
    }
    public function name(): string
    {
        return 'regex';
    }
    public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation
    {
        return is_string($attribute->value) && preg_match($this->pattern, $attribute->value) === 1 ? null : new RuleViolation($this->name());
    }
}
