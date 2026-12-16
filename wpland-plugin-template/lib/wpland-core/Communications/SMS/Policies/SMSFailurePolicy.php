<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Policies;

use WPLand\Core\Communications\Enums\MessageStatus;
use WPLand\Core\Communications\SMS\Data\SMSFailureType;

/** Only documented, definite rejections may be retried automatically. */
final class SMSFailurePolicy
{
    public static function type(string $gateway, string $status, ?string $code, ?int $httpStatus): ?string
    {
        return self::classify($gateway, $status, $code, $httpStatus)?->value;
    }

    public static function classify(string $gateway, MessageStatus|string $status, ?string $code, ?int $httpStatus): ?SMSFailureType
    {
        $status = is_string($status) ? MessageStatus::from($status) : $status;
        if ($status === MessageStatus::Accepted) {
            return null;
        }
        if ($status === MessageStatus::Unknown) {
            return SMSFailureType::Uncertain;
        }
        if (in_array($code, ['invalid_configuration', 'invalid_message', 'invalid_recipient', 'empty_message'], true)) {
            return SMSFailureType::Permanent;
        }
        $temporary = match ($gateway) {
            'ippanel' => $httpStatus === 429,
            default => false,
        };
        if ($temporary) {
            return SMSFailureType::Temporary;
        }

        return SMSFailureType::Unclassified;
    }

    /** A null delay disables retry, including an impractically large Retry-After. */
    public static function delay(array $headers, int $now): ?int
    {
        $values = [];
        foreach ($headers as $name => $value) {
            if (strtolower((string) $name) === 'retry-after') {
                foreach ((array) $value as $entry) {
                    $values[] = $entry;
                }
            }
        }
        if (count($values) !== 1 || !is_string($values[0])) {
            return 0;
        }
        $value = trim($values[0]);
        if (preg_match('/^[0-9]+$/D', $value)) {
            $seconds = (float) $value;
            return $seconds <= 604800 ? (int) $seconds : null;
        }
        $date = \DateTimeImmutable::createFromFormat('!D, d M Y H:i:s \G\M\T', $value, new \DateTimeZone('UTC'));
        if ($date === false || $date->format('D, d M Y H:i:s \G\M\T') !== $value) {
            return 0;
        }
        $seconds = max(0, $date->getTimestamp() - $now);
        return $seconds <= 604800 ? $seconds : null;
    }
}
