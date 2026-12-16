<?php

declare(strict_types=1);

namespace WPLand\Core\Communications\Bots\Contracts;

use WPLand\Core\Communications\Bots\Enums\MembershipPrompt;

interface MembershipMessages
{
    public function forPrompt(MembershipPrompt $prompt): string;
}
