<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Contracts;

use WPLand\Core\Communications\SMS\Sending\SMSPriorityBuilder;

interface PrioritySMSService
{
    public function priorities(?int $jobId = null, int $attemptNumber = 1): SMSPriorityBuilder;
}
