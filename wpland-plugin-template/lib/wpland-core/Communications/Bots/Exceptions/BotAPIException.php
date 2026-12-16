<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Exceptions;

use WPLand\Core\Communications\Bots\Enums\BotErrorReason;

final class BotAPIException extends \RuntimeException
{
    public function __construct(private BotErrorReason $reason, string $message)
    {
        parent::__construct($message);
    }

    public function reason(): BotErrorReason
    {
        return $this->reason;
    }
}
