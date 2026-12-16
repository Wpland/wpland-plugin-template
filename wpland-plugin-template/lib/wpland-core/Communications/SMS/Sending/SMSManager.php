<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Sending;

use WPLand\Core\Communications\SMS\Data\SMSMessage;
use WPLand\Core\Communications\SMS\Data\SMSResult;
use WPLand\Core\Communications\SMS\Gateways\GatewayRegistry;
use WPLand\Core\Http\Client\Contracts\HttpClient;

final class SMSManager
{
    public function __construct(private GatewayRegistry $registry, private HttpClient $http)
    {
    }

    /** @param null|\Closure(SMSMessage, SMSResult): void $onResult */
    public function gateway(string $name, array $configuration, ?\Closure $onResult = null): SMSBuilder
    {
        return new SMSBuilder($this->registry->resolve($name, $this->http, $configuration), $onResult);
    }

    /**
     * @param array<string, array> $configurations
     * @param null|\Closure(SMSMessage, SMSResult): void $onResult
     */
    public function priorities(array $configurations, ?\Closure $onResult = null): SMSPriorityBuilder
    {
        return new SMSPriorityBuilder(fn (string $name): SMSBuilder => $this->gateway($name, $configurations[$name] ?? []), $onResult);
    }

}
