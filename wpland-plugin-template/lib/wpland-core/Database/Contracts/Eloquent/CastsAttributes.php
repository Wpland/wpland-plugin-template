<?php

declare(strict_types=1);

namespace WPLand\Core\Database\Contracts\Eloquent;

use WPLand\Core\Database\Eloquent\Model;

interface CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed;
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed;
}
