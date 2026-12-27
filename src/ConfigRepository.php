<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core;

/**
 * Turns a package configuration array (snake_case keys, values from env()) into SDK client options.
 */
final class ConfigRepository
{
    /** Standard configuration keys and the SDK option each one maps to. */
    public const STANDARD_MAP = [
        'base_url' => 'baseUrl',
        'key' => 'apiKey',
        'secret' => 'apiSecret',
        'timeout' => 'timeout',
        'max_retries' => 'maxRetries',
        'max_retry_delay' => 'maxRetryDelay',
        'user_agent' => 'userAgent',
        'headers' => 'headers',
    ];

    /**
     * Map configuration values to SDK options, dropping null and empty values so that the SDK falls back
     * to its own defaults and environment variables.
     *
     * @param array<string, mixed> $config
     * @param array<string, string> $map configuration key => SDK option name
     *
     * @return array<string, mixed>
     */
    public static function clientOptions(array $config, array $map = self::STANDARD_MAP): array
    {
        $options = [];
        foreach ($map as $configKey => $option) {
            if (!\array_key_exists($configKey, $config)) {
                continue;
            }
            $value = $config[$configKey];
            if ($value === null || $value === '' || $value === []) {
                continue;
            }
            $options[$option] = match ($option) {
                'timeout', 'maxRetryDelay' => (float) $value,
                'maxRetries' => (int) $value,
                default => $value,
            };
        }

        return $options;
    }

    /**
     * Read a non-empty string value.
     *
     * @param array<string, mixed> $config
     */
    public static function string(array $config, string $key): ?string
    {
        $value = $config[$key] ?? null;

        return \is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
