<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Tests;

use HiTechCloud\Laravel\Core\ConfigRepository;
use HiTechCloud\Laravel\Core\Http\WebhookMiddleware;
use HiTechCloud\Laravel\Core\PackageRegistry;
use HiTechCloud\Laravel\Core\Tests\Fixtures\FakeClient;
use HiTechCloud\Laravel\Core\Tests\Fixtures\FakeWebhookMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

final class CoreTest extends TestCase
{
    public function testClientIsASingletonBuiltFromConfig(): void
    {
        $client = $this->app->make(FakeClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-fake'));
        self::assertSame(['apiKey' => 'fake_key', 'timeout' => 10.0], $client->options);
    }

    public function testConfigOverridesAreApplied(): void
    {
        config(['hitechcloud-fake.base_url' => 'https://example.test/v1', 'hitechcloud-fake.max_retries' => '5']);
        $this->app->forgetInstance(FakeClient::class);
        self::assertSame('https://example.test/v1', $this->app->make(FakeClient::class)->options['baseUrl']);
    }

    public function testClientOptionsMapping(): void
    {
        $options = ConfigRepository::clientOptions(['base_url' => '', 'key' => 'k', 'secret' => null, 'max_retries' => '2', 'other' => 'x']);
        self::assertSame(['apiKey' => 'k', 'maxRetries' => 2], $options);
        self::assertSame('v', ConfigRepository::string(['a' => ' v '], 'a'));
        self::assertNull(ConfigRepository::string(['a' => ''], 'a'));
    }

    public function testRegistryAndAboutCommand(): void
    {
        $packages = $this->app->make(PackageRegistry::class)->all();
        self::assertSame('hitechcloud/fake-laravel', $packages[0]['name']);
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/fake-laravel')->assertExitCode(0);
    }

    public function testWebhookMiddlewareAcceptsValidSignature(): void
    {
        Route::post('/hook', static fn (Request $request) => response()->json(['event' => $request->attributes->get(WebhookMiddleware::ATTRIBUTE)]))
            ->middleware(FakeWebhookMiddleware::class);
        $body = '{"event":"test"}';
        $response = $this->call('POST', '/hook', [], [], [], [
            'HTTP_X_SIGNATURE' => hash_hmac('sha256', $body, 'whsec_test'),
            'CONTENT_TYPE' => 'application/json',
        ], $body);
        $response->assertOk()->assertJson(['event' => ['event' => 'test']]);
    }

    public function testWebhookMiddlewareRejectsInvalidSignature(): void
    {
        Route::post('/hook', static fn () => response()->json(['reached' => true]))->middleware(FakeWebhookMiddleware::class);
        $response = $this->call('POST', '/hook', [], [], [], ['HTTP_X_SIGNATURE' => 'bad', 'CONTENT_TYPE' => 'application/json'], '{"event":"test"}');
        $response->assertStatus(401)->assertJson(['ok' => false, 'error' => 'invalid_signature']);
    }

    public function testWebhookMiddlewareNeedsSecret(): void
    {
        config(['hitechcloud-fake.webhook_secret' => null]);
        Route::post('/hook', static fn () => response()->json(['reached' => true]))->middleware(FakeWebhookMiddleware::class);
        $this->call('POST', '/hook', [], [], [], [], '{}')->assertStatus(500);
    }

    public function testFlattenHeaders(): void
    {
        self::assertSame(['x-a' => '1', 'x-b' => '2'], WebhookMiddleware::flattenHeaders(['X-A' => ['1', '3'], 'x-b' => '2', 'x-c' => [null]]));
    }
}
