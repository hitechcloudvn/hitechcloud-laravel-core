<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

/**
 * Base class for HiTechCloud product packages: merges and publishes the configuration file, registers the SDK
 * client as a singleton (with an alias for the facade) and registers the package's Artisan commands.
 */
abstract class BaseServiceProvider extends ServiceProvider
{
    /** Configuration key, e.g. `hitechcloud-sender` (file config/hitechcloud-sender.php). */
    abstract protected function configKey(): string;

    /** Absolute path of the package configuration file. */
    abstract protected function configPath(): string;

    /** Fully-qualified class name of the SDK client. */
    abstract protected function clientClass(): string;

    /**
     * Build the SDK client from the package configuration.
     *
     * @param array<string, mixed> $config
     */
    abstract protected function makeClient(Application $app, array $config): object;

    /** Composer package name, shown by `hitechcloud:about`. */
    abstract protected function packageName(): string;

    /** Package version, shown by `hitechcloud:about`. */
    protected function packageVersion(): string
    {
        return '0.1.0';
    }

    /** Container alias of the client (used by the facade). */
    protected function alias(): string
    {
        return $this->configKey();
    }

    /**
     * Artisan command classes of the package.
     *
     * @return list<class-string>
     */
    protected function commandClasses(): array
    {
        return [];
    }

    public function register(): void
    {
        $this->mergeConfigFrom($this->configPath(), $this->configKey());
        $class = $this->clientClass();
        $this->app->singleton($class, function (Application $app): object {
            /** @var array<string, mixed> $config */
            $config = (array) $app->make('config')->get($this->configKey(), []);

            return $this->makeClient($app, $config);
        });
        $this->app->alias($class, $this->alias());
        $this->app->singletonIf(PackageRegistry::class);
    }

    public function boot(): void
    {
        $this->app->make(PackageRegistry::class)->register(
            $this->packageName(),
            $this->packageVersion(),
            $this->clientClass(),
            $this->configKey(),
        );
        if ($this->app->runningInConsole()) {
            $this->publishes([$this->configPath() => $this->app->configPath($this->configKey() . '.php')], $this->configKey() . '-config');
            $this->commands($this->commandClasses());
        }
    }

    /**
     * Resolve an optional binding (for example a custom HTTP sender bound by the application or a test).
     */
    protected function optional(Application $app, string $abstract): ?object
    {
        return $app->bound($abstract) ? $app->make($abstract) : null;
    }
}
