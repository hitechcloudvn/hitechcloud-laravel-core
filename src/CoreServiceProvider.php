<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core;

use HiTechCloud\Laravel\Core\Console\AboutCommand;
use Illuminate\Support\ServiceProvider;

/** Registers the shared registry and the `hitechcloud:about` command. */
final class CoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singletonIf(PackageRegistry::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([AboutCommand::class]);
        }
    }
}
