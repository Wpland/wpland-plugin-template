<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\SMS\Gateways\IPPanel;

use WPLand\Core\Communications\SMS\Gateways\IPPanel\IPPanel;
use WPLand\Core\Support\Validation\Rules\TypeRule;

final class IPPanelSenderRule extends TypeRule
{
    public function name(): string
    {
        return 'ip_panel_sender';
    }

    protected function passes(mixed $value): bool
    {
        return is_string($value) && ($value === '' || IPPanel::isValidSender($value));
    }
}
