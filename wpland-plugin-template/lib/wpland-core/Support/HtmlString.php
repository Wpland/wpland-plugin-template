<?php

declare(strict_types=1);

namespace WPLand\Core\Support;

use WPLand\Core\Contracts\Htmlable;

final class HtmlString implements Htmlable, \Stringable
{
    public function __construct(private string $html = '')
    {
    }
    public function toHtml(): string
    {
        return $this->html;
    }
    public function __toString(): string
    {
        return $this->html;
    }
    public function isEmpty(): bool
    {
        return $this->html === '';
    }
}
