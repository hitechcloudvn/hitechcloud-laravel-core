<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Tests\Fixtures;

final class FakeClient
{
    /** @param array<string, mixed> $options */
    public function __construct(public readonly array $options)
    {
    }
}
