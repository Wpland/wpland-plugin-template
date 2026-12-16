<?php

declare(strict_types=1);

namespace WPLand\Core\Database\Eloquent;

interface Scope
{
    public function apply(Builder $builder, Model $model): void;
}
