<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Phone;

final class PhoneNumber
{
    /**
     * Normalize a phone value to digits-only E.164 (no leading '+').
     * Accepts optional '+', spaces, parentheses, and hyphens.
     */
    public static function normalize(string $number): ?string
    {
        $number = preg_replace('/[\s()\-]+/u', '', $number) ?? '';
        if ($number === '') {
            return null;
        }
        if (str_starts_with($number, '00')) {
            $number = substr($number, 2);
        } elseif (str_starts_with($number, '+')) {
            $number = substr($number, 1);
        }
        if (preg_match('/^[1-9][0-9]{7,14}$/D', $number) !== 1) {
            return null;
        }

        return $number;
    }
}
