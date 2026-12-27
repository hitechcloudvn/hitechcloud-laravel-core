# HiTechCloud Laravel Core

[English](README.md)

Nền dùng chung cho các gói Laravel của HiTechCloud (`hitechcloud/<sản-phẩm>-laravel`). Ứng dụng thường không cài trực tiếp: mỗi gói sản phẩm tự kéo gói này.

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Thành phần

| Lớp | Công dụng |
| --- | --- |
| `HiTechCloud\Laravel\Core\BaseServiceProvider` | Gộp và publish `config/hitechcloud-<sản-phẩm>.php`, đăng ký client SDK dạng singleton kèm alias cho facade, đăng ký lệnh Artisan |
| `HiTechCloud\Laravel\Core\ConfigRepository` | Chuyển `base_url`, `key`, `secret`, `timeout`, `max_retries`, `max_retry_delay`, `user_agent`, `headers` thành tuỳ chọn SDK |
| `HiTechCloud\Laravel\Core\Http\WebhookMiddleware` | Xác minh chữ ký webhook trên body thô; sai thì trả 401 JSON; sự kiện đã giải mã nằm ở `$request->attributes->get('hitechcloud_webhook')` |
| `hitechcloud:about` | Liệt kê các gói HiTechCloud đã cài |

## Cài đặt (khi gói chưa lên Packagist)

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/laravel-core:^0.1
```

## Viết gói sản phẩm

Kế thừa `BaseServiceProvider` và cài đặt `configKey()`, `configPath()`, `clientClass()`, `packageName()`, `makeClient()` (xem ví dụ trong README tiếng Anh).

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
