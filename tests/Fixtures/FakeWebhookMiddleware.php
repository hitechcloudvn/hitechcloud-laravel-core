<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Tests\Fixtures;

use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;

final class FakeWebhookMiddleware extends WebhookMiddleware
{
    protected function secret(): ?string
    {
        $secret = config('hitechcloud-fake.webhook_secret');

        return \is_string($secret) ? $secret : null;
    }

    protected function verify(string $payload, array $headers, string $secret): mixed
    {
        $signature = self::flattenHeaders($headers)['x-signature'] ?? '';
        if (!hash_equals(hash_hmac('sha256', $payload, $secret), $signature)) {
            throw new \RuntimeException('signature mismatch');
        }

        return json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
    }
}
