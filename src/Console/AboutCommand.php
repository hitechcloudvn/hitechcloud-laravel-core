<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Console;

use HiTechCloud\Laravel\Core\PackageRegistry;
use Illuminate\Console\Command;

/** Lists the HiTechCloud packages installed in the application. */
final class AboutCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:about';

    /** @var string */
    protected $description = 'List the installed HiTechCloud SDK packages';

    public function handle(PackageRegistry $registry): int
    {
        $packages = $registry->all();
        if ($packages === []) {
            $this->line('No HiTechCloud product package is registered.');

            return self::SUCCESS;
        }
        $this->table(['Package', 'Version', 'Client', 'Config'], array_map(
            static fn (array $p): array => [$p['name'], $p['version'], $p['client'], $p['config']],
            $packages,
        ));
        $this->line('Docs: https://developers.hitechcloud.vn/sdk');

        return self::SUCCESS;
    }
}
