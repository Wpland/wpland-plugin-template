<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Data;

use WPLand\Core\Support\Phone\PhoneNumber;
use InvalidArgumentException;

/** Shared recipient contract; the factories preserve the original creation API. */
abstract class SMSMessage
{
    public readonly string $recipient;

    protected function __construct(string $recipient)
    {
        $this->recipient = PhoneNumber::normalize($recipient)
            ?? throw new InvalidArgumentException(__('Invalid E.164 phone number.', WPLAND_CORE));
    }

    public static function text(string $recipient, string $text): SimpleSMSMessage
    {
        return new SimpleSMSMessage($recipient, $text);
    }

    public static function pattern(string $recipient, string $template, array $variables): PatternSMSMessage
    {
        return new PatternSMSMessage($recipient, $template, $variables);
    }
}
