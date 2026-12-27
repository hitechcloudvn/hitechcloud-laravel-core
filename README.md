# HiTechCloud Laravel Core

[Tiếng Việt](README.vi.md)

Shared foundation for the HiTechCloud Laravel packages (`hitechcloud/<product>-laravel`). Applications normally do not install it directly: each product package requires it.

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## What it provides

| Class | Purpose |
| --- | --- |
| `HiTechCloud\Laravel\Core\BaseServiceProvider` | Merges/publishes `config/hitechcloud-<product>.php`, registers the SDK client as a singleton with an alias used by the facade, registers commands |
| `HiTechCloud\Laravel\Core\ConfigRepository` | Maps `base_url`, `key`, `secret`, `timeout`, `max_retries`, `max_retry_delay`, `user_agent`, `headers` to SDK options |
| `HiTechCloud\Laravel\Core\Http\WebhookMiddleware` | Verifies the webhook signature over the raw body; 401 JSON on failure; decoded event in `$request->attributes->get('hitechcloud_webhook')` |
| `hitechcloud:about` | Lists the installed HiTechCloud packages |

## Installation (until the package is on Packagist)

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/laravel-core:^0.1
```

## Writing a product package

```php
final class SenderServiceProvider extends \HiTechCloud\Laravel\Core\BaseServiceProvider
{
    protected function configKey(): string { return 'hitechcloud-sender'; }
    protected function configPath(): string { return __DIR__ . '/../config/hitechcloud-sender.php'; }
    protected function clientClass(): string { return \HiTechCloud\Sender\SenderClient::class; }
    protected function packageName(): string { return 'hitechcloud/sender-laravel'; }

    protected function makeClient(Application $app, array $config): object
    {
        return new \HiTechCloud\Sender\SenderClient(ConfigRepository::clientOptions($config));
    }
}
```

## Tests

```bash
composer install
vendor/bin/phpunit
```

## License

MIT, see [LICENSE](LICENSE).
