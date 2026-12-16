<?php

declare(strict_types=1);

namespace WPLand\Core\UI\Contracts;

use WPLand\Core\Contracts\Arrayable;

interface Page extends Arrayable
{
    public function id(): string;
    public function title(): string;
    public function capability(): string;
    public function canView(): bool;
}
