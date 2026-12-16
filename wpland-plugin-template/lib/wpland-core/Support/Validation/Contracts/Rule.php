<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Contracts;

use WPLand\Core\Support\Validation\Attribute;
use WPLand\Core\Support\Validation\RuleViolation;
use WPLand\Core\Support\Validation\ValidationContext;

interface Rule
{
    public function name(): string;

    public function validate(Attribute $attribute, ValidationContext $context): ?RuleViolation;
}
