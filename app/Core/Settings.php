<?php
namespace App\Core;

class Settings
{
    public static function get(string $key, $default = null)
    {
        return setting($key, $default);
    }

    public static function set(string $key, $value): void
    {
        set_setting($key, $value);
    }

    public static function many(array $keys): array
    {
        $out = [];
        foreach ($keys as $k) $out[$k] = setting($k);
        return $out;
    }
}
