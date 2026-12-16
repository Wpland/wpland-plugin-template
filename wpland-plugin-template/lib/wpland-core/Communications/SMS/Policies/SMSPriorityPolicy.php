<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Policies;

use WPLand\Core\Communications\Enums\MessageStatus;
use WPLand\Core\Communications\SMS\Contracts\SMSRoutingPolicy;

final class SMSPriorityPolicy implements SMSRoutingPolicy
{
    public function eligibleGateways(array $configured, ?array $allowed): array
    {
        return $allowed === null ? array_values($configured) : array_values(array_intersect($configured, $allowed));
    }

    public function shouldContinue(MessageStatus $status): bool
    {
        return $status === MessageStatus::Rejected;
    }
}
