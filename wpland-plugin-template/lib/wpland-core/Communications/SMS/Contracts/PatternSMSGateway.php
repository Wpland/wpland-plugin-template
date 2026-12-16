<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Contracts;

use WPLand\Core\Communications\SMS\Data\PatternSMSMessage;
use WPLand\Core\Communications\SMS\Data\SMSResult;

interface PatternSMSGateway
{
    public function sendPattern(PatternSMSMessage $message): SMSResult;
}
