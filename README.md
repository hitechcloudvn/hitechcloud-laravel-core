<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Laravel Core: The shared service provider, config mapping and webhook middleware of our Laravel packages"></p>

# HiTechCloud Laravel Core

**English** · [Tiếng Việt](README.vi.md)

Base package for the `hitechcloud/<product>-laravel` packages. It registers an SDK client as a singleton, maps the config file to SDK options and verifies webhooks. Applications do not install it directly; Composer brings it in with a product package. Read on if you build a package yourself. Needs PHP 8.2 or newer and Laravel 10, 11 or 12.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-laravel-core-en.pptx), [PDF](docs/presentation/hitechcloud-laravel-core-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What a package inherits: Service provider; Config mapping; Webhook middleware; hitechcloud:about"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Discovery → Config → Client → Commands"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-laravel-core/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-laravel-core/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/laravel-core)](https://packagist.org/packages/hitechcloud/laravel-core)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.

## What it provides

| Class | Purpose |
| --- | --- |
| `HiTechCloud\Laravel\Core\BaseServiceProvider` | Merges/publishes `config/hitechcloud-<product>.php`, registers the SDK client as a singleton with an alias used by the facade, registers commands |
| `HiTechCloud\Laravel\Core\ConfigRepository` | Maps `base_url`, `key`, `secret`, `timeout`, `max_retries`, `max_retry_delay`, `user_agent`, `headers` to SDK options |
| `HiTechCloud\Laravel\Core\Http\WebhookMiddleware` | Verifies the webhook signature over the raw body; 401 JSON on failure; decoded event in `$request->attributes->get('hitechcloud_webhook')` |
| `hitechcloud:about` | Lists the installed HiTechCloud packages |

## Installation

From [Packagist](https://packagist.org/packages/hitechcloud/laravel-core):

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

Publish tags follow the config name: `hitechcloud-sender-config` for the class above.

## Product packages

Packages that use this base:

[ai](https://github.com/hitechcloudvn/hitechcloud-ai-laravel) · [ai-shield](https://github.com/hitechcloudvn/hitechcloud-ai-shield-laravel) · [compute](https://github.com/hitechcloudvn/hitechcloud-compute-laravel) · [datacenter](https://github.com/hitechcloudvn/hitechcloud-datacenter-laravel) · [domain](https://github.com/hitechcloudvn/hitechcloud-domain-laravel) · [einvoice](https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel) · [ekyc](https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel) · [gpu](https://github.com/hitechcloudvn/hitechcloud-gpu-laravel) · [hosting-email](https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel) · [id](https://github.com/hitechcloudvn/hitechcloud-id-laravel) · [legaldocs](https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel) · [licensing](https://github.com/hitechcloudvn/hitechcloud-licensing-laravel) · [managed-dns](https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel) · [managed-services](https://github.com/hitechcloudvn/hitechcloud-managed-services-laravel) · [network](https://github.com/hitechcloudvn/hitechcloud-network-laravel) · [payconnect](https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel) · [pdp](https://github.com/hitechcloudvn/hitechcloud-pdp-laravel) · [pki](https://github.com/hitechcloudvn/hitechcloud-pki-laravel) · [rdap](https://github.com/hitechcloudvn/hitechcloud-rdap-laravel) · [registrar](https://github.com/hitechcloudvn/hitechcloud-registrar-laravel) · [sender](https://github.com/hitechcloudvn/hitechcloud-sender-laravel) · [software-licenses](https://github.com/hitechcloudvn/hitechcloud-software-licenses-laravel) · [status-page](https://github.com/hitechcloudvn/hitechcloud-status-page-laravel) · [storage](https://github.com/hitechcloudvn/hitechcloud-storage-laravel)

## Tests

```bash
composer install
vendor/bin/phpunit
```

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
