<?php

namespace App\Support\Health;

class IgnoredAdvisories
{
    /**
     * The advisory ids Composer ignores (config.policy.advisories.ignore-id),
     * so the security advisories health check skips the same ones.
     *
     * @return array<int, string>
     */
    public static function fromComposer(?string $path = null): array
    {
        $path ??= base_path('composer.json');

        if (! is_file($path)) {
            return [];
        }

        $ids = data_get(json_decode((string) file_get_contents($path), true), 'config.policy.advisories.ignore-id');

        if (! is_array($ids)) {
            return [];
        }

        return array_values(array_map('strval', array_is_list($ids) ? $ids : array_keys($ids)));
    }
}
