<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Contracts;

use WPLand\Core\Communications\SMS\Data\SMSMessage;
use WPLand\Core\Communications\SMS\Data\SMSResult;

/** Compatibility contract for gateways implementing the original send/credit API. */
interface SMSGateway extends SMSGatewayCredit
{
    public function send(SMSMessage $message): SMSResult;
}
