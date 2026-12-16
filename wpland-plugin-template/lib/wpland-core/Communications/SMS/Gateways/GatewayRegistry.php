<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Gateways;

use WPLand\Core\Http\Client\Contracts\HttpClient;
use WPLand\Core\Communications\SMS\Contracts\SMSGateway;
use WPLand\Core\Communications\SMS\Contracts\SimpleSMSGateway;
use WPLand\Core\Communications\SMS\Contracts\PatternSMSGateway;
use WPLand\Core\Communications\SMS\Contracts\SMSGatewayCredit;

final class GatewayRegistry
{
    private array $factories = [];

    public static function defaults(): self
    {
        $registry = new self();
        foreach (['ippanel' => IPPanel\IPPanel::class] as $name => $class) {
            $registry->register($name, static fn (HttpClient $http, array $config): SMSGateway => new $class($http, $config));
        }
        return $registry;
    }

    public function register(string $name, callable $factory): void
    {
        if (!preg_match('/^[a-z][a-z0-9_]*$/D', $name) || isset($this->factories[$name])) {
            throw new \InvalidArgumentException(__('Invalid or duplicate SMS gateway name.', WPLAND_CORE));
        }
        $this->factories[$name] = $factory;
    }

    public function resolve(string $name, HttpClient $http, array $config): SMSGateway|SimpleSMSGateway|PatternSMSGateway|SMSGatewayCredit
    {
        if (!isset($this->factories[$name])) {
            throw new \InvalidArgumentException(__('Unknown SMS gateway.', WPLAND_CORE));
        }
        $gateway = ($this->factories[$name])($http, $config);
        if (!$gateway instanceof SMSGateway && !$gateway instanceof SimpleSMSGateway
            && !$gateway instanceof PatternSMSGateway && !$gateway instanceof SMSGatewayCredit) {
            throw new \LogicException(__('SMS factory must return an SMSGateway.', WPLAND_CORE));
        }
        return $gateway;
    }
}
