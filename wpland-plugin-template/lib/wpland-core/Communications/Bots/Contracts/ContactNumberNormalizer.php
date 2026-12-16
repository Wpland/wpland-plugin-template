<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Contracts;

interface ContactNumberNormalizer
{
    public function normalize(string $number): ?string;
}
