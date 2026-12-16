<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Numbers;

use WPLand\Core\Communications\Bots\Contracts\ContactNumberNormalizer;
use WPLand\Core\Support\Phone\PhoneNumber;

final class DefaultContactNumberNormalizer implements ContactNumberNormalizer
{
    public function normalize(string $number): ?string
    {
        return PhoneNumber::normalize($number);
    }
}
