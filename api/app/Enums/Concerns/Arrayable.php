<?php

namespace App\Enums\Concerns;

trait Arrayable
{
    /**
     * Returns the values of the enum into array.
     *
     * @return list<int|string>
     */
    public static function toArray(): array
    {
        return array_column(static::cases(), 'value');
    }
}