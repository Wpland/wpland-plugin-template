<?php

declare(strict_types=1);

namespace WPLand\Core\Support\Helper;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Exception;

final class Date
{
    public static function getDateTime(
        DateTimeInterface|int|string $timestamp = 'now',
        string $format = 'Y-m-d H:i:s',
    ): string {
        $date = self::siteDate($timestamp);

        return $date === null ? '' : $date->format($format);
    }

    private static function siteDate(DateTimeInterface|int|string $timestamp): ?DateTimeImmutable
    {
        $utc = new DateTimeZone('UTC');
        try {
            $date = $timestamp instanceof DateTimeInterface
                ? DateTimeImmutable::createFromInterface($timestamp)
                : new DateTimeImmutable(is_numeric($timestamp) ? '@' . $timestamp : ($timestamp ?: 'now'), $utc);

            return $date->setTimezone(function_exists('wp_timezone') ? wp_timezone() : $utc);
        } catch (Exception) {
            return null;
        }
    }
}
