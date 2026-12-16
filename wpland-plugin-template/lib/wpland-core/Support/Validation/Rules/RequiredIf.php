<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Rules;

use WPLand\Core\Support\Validation\Attribute;
use WPLand\Core\Support\Validation\Contracts\ImplicitRule;
use WPLand\Core\Support\Validation\RuleViolation;
use WPLand\Core\Support\Validation\ValidationContext;

final class RequiredIf implements ImplicitRule
{
    public function __construct(private string $other, private array $values)
    {
        if ($other === '' || $values === []) {
            throw new \InvalidArgumentException(__('The required_if rule needs a field and value.', WPLAND_CORE));
        }
    }
    public function name(): string
    {
        return 'required_if';
    }
    public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation
    {
        $required = in_array($context->get($this->other), $this->values, true);
        return $required && (!$attribute->present || Required::empty($attribute->value))
            ? new RuleViolation($this->name(), ['other' => $this->other, 'value' => implode(', ', $this->values)]) : null;
    }
}
