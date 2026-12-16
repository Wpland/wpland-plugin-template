<?php

declare(strict_types=1);

namespace WPLand\Core\Contracts;

interface Htmlable
{
    public function toHtml(): string;
}
