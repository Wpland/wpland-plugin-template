<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Contracts;

interface SMSGatewayCredit
{
    public function credit(): float;
}
