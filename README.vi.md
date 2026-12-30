<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Laravel Core: Service provider, cấu hình và middleware webhook chung của các gói Laravel HiTechCloud"></p>

# HiTechCloud Laravel Core

[English](README.md) · **Tiếng Việt**

Gói nền của các gói `hitechcloud/<sản-phẩm>-laravel`. Gói đăng ký client SDK dạng singleton, chuyển tệp cấu hình thành tuỳ chọn SDK và kiểm chữ ký webhook. Ứng dụng không cần cài trực tiếp; Composer tự kéo theo gói sản phẩm. Phần dưới dành cho ai muốn tự viết gói. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-laravel-core-vi.pptx), [PDF](docs/presentation/hitechcloud-laravel-core-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói con được thừa hưởng gì: Service provider; Chuyển cấu hình; Middleware webhook; hitechcloud:about"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Nhận gói → Cấu hình → Client → Lệnh"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-laravel-core/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-laravel-core/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/laravel-core)](https://packagist.org/packages/hitechcloud/laravel-core)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.

## Thành phần

| Lớp | Công dụng |
| --- | --- |
| `HiTechCloud\Laravel\Core\BaseServiceProvider` | Gộp và publish `config/hitechcloud-<sản-phẩm>.php`, đăng ký client SDK dạng singleton kèm alias cho facade, đăng ký lệnh Artisan |
| `HiTechCloud\Laravel\Core\ConfigRepository` | Chuyển `base_url`, `key`, `secret`, `timeout`, `max_retries`, `max_retry_delay`, `user_agent`, `headers` thành tuỳ chọn SDK |
| `HiTechCloud\Laravel\Core\Http\WebhookMiddleware` | Xác minh chữ ký webhook trên body thô; sai thì trả 401 JSON; sự kiện đã giải mã nằm ở `$request->attributes->get('hitechcloud_webhook')` |
| `hitechcloud:about` | Liệt kê các gói HiTechCloud đã cài |

## Cài đặt

Từ [Packagist](https://packagist.org/packages/hitechcloud/laravel-core):

```bash
composer require hitechcloud/laravel-core:^0.1
```

## Viết gói sản phẩm

Kế thừa `BaseServiceProvider` và cài đặt năm phương thức:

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

Tag publish đặt theo tên cấu hình: lớp trên dùng tag `hitechcloud-sender-config`.

## Các gói sản phẩm

Các gói đang dùng phần nền này:

[ai](https://github.com/hitechcloudvn/hitechcloud-ai-laravel) · [ai-shield](https://github.com/hitechcloudvn/hitechcloud-ai-shield-laravel) · [compute](https://github.com/hitechcloudvn/hitechcloud-compute-laravel) · [datacenter](https://github.com/hitechcloudvn/hitechcloud-datacenter-laravel) · [domain](https://github.com/hitechcloudvn/hitechcloud-domain-laravel) · [einvoice](https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel) · [ekyc](https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel) · [gpu](https://github.com/hitechcloudvn/hitechcloud-gpu-laravel) · [hosting-email](https://github.com/hitechcloudvn/hitechcloud-hosting-email-laravel) · [id](https://github.com/hitechcloudvn/hitechcloud-id-laravel) · [legaldocs](https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel) · [licensing](https://github.com/hitechcloudvn/hitechcloud-licensing-laravel) · [managed-dns](https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel) · [managed-services](https://github.com/hitechcloudvn/hitechcloud-managed-services-laravel) · [network](https://github.com/hitechcloudvn/hitechcloud-network-laravel) · [payconnect](https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel) · [pdp](https://github.com/hitechcloudvn/hitechcloud-pdp-laravel) · [pki](https://github.com/hitechcloudvn/hitechcloud-pki-laravel) · [rdap](https://github.com/hitechcloudvn/hitechcloud-rdap-laravel) · [registrar](https://github.com/hitechcloudvn/hitechcloud-registrar-laravel) · [sender](https://github.com/hitechcloudvn/hitechcloud-sender-laravel) · [software-licenses](https://github.com/hitechcloudvn/hitechcloud-software-licenses-laravel) · [status-page](https://github.com/hitechcloudvn/hitechcloud-status-page-laravel) · [storage](https://github.com/hitechcloudvn/hitechcloud-storage-laravel)

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
