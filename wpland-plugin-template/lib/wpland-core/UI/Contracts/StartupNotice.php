<?php

declare(strict_types=1);

namespace WPLand\Core\UI\Contracts;

interface StartupNotice
{
    /** @return array{type: string, messages: list<string>}|null */
    public function notice(): ?array;
}
