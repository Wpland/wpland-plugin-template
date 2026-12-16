<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Validation\Contracts;

interface MessageProvider
{
    public function message(string $rule): string;
}
