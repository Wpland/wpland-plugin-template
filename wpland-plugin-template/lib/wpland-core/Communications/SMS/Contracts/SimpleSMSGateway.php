<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Contracts;

use WPLand\Core\Communications\SMS\Data\SimpleSMSMessage;
use WPLand\Core\Communications\SMS\Data\SMSResult;

interface SimpleSMSGateway
{
    public function sendSimple(SimpleSMSMessage $message): SMSResult;
}
