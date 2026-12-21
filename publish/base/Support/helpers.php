<?php

use Illuminate\Contracts\Auth\Authenticatable;

if (! function_exists('user')) {
    function user(): ?Authenticatable
    {
        if (auth()->check()) {
            return auth()->user();
        }

        if (config('auth.guards.api') && auth('api')->check()) {
            return auth('api')->user();
        }

        return null;
    }
}

if (! function_exists('custom_hash')) {
    /**
     * @param  string|int  ...$values
     */
    function custom_hash(...$values): string
    {
        return hash('sha512', '@pp-'.implode('-', $values));
    }
}

if (! function_exists('small_hash')) {
    /**
     * @param  string  $input
     */
    function small_hash($input): string
    {
        return hash('crc32', $input);
    }
}
