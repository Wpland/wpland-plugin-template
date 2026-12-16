<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Rules;

use WPLand\Core\Support\Validation\{Attribute, RuleViolation, ValidationContext};
use WPLand\Core\Support\Validation\Contracts\Rule;

abstract class TypeRule implements Rule
{
    final public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation
    {
        return $this->passes($attribute->value) ? null : new RuleViolation($this->name());
    }
    abstract protected function passes(mixed $value): bool;
}
