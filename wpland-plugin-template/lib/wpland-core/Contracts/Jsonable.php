<?php

declare(strict_types=1);

namespace WPLand\Core\Contracts;

interface Jsonable
{
    public function toJson(int $options = 0): string;
}
