<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Rules;

use WPLand\Core\Support\Validation\{Attribute, RuleViolation, ValidationContext};
use WPLand\Core\Support\Validation\Contracts\Rule;

final class NotInRule implements Rule
{
    public function __construct(private array $values)
    {
        if ($values === []) {
            throw new \InvalidArgumentException(__('The not_in rule needs at least one prohibited value.', WPLAND_CORE));
        }
    }
    public function name(): string
    {
        return 'not_in';
    }
    public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation
    {
        return !in_array($attribute->value, $this->values, true) ? null : new RuleViolation($this->name());
    }
}
