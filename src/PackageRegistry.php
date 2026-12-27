<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core;

/**
 * Keeps track of the HiTechCloud packages registered in the application (shown by `hitechcloud:about`).
 */
final class PackageRegistry
{
    /** @var array<string, array{name: string, version: string, client: string, config: string}> */
    private array $packages = [];

    public function register(string $name, string $version, string $clientClass, string $configKey): void
    {
        $this->packages[$name] = ['name' => $name, 'version' => $version, 'client' => $clientClass, 'config' => $configKey];
    }

    /**
     * @return list<array{name: string, version: string, client: string, config: string}>
     */
    public function all(): array
    {
        $packages = $this->packages;
        ksort($packages);

        return array_values($packages);
    }
}
