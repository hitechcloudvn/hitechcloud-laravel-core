<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Tests\Fixtures;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;

final class FakeServiceProvider extends BaseServiceProvider
{
    protected function configKey(): string
    {
        return 'hitechcloud-fake';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/fake.php';
    }

    protected function clientClass(): string
    {
        return FakeClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/fake-laravel';
    }

    protected function makeClient(Application $app, array $config): object
    {
        return new FakeClient(ConfigRepository::clientOptions($config));
    }
}
