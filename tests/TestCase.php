<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Core\Tests\Fixtures\FakeServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, FakeServiceProvider::class];
    }
}
