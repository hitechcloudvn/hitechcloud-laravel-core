<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Laravel Core"></p>

# Showcase: HiTechCloud Laravel Core

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Service provider, cấu hình và middleware webhook chung của các gói Laravel HiTechCloud.

Tải về: [PowerPoint](hitechcloud-laravel-core-vi.pptx) · [PDF](hitechcloud-laravel-core-vi.pdf)

## Một gói sản phẩm chỉ còn một lớp nhỏ

| Trước đây | Với dự án này |
| --- | --- |
| Gói nào cũng lặp lại đoạn publish, gộp cấu hình và bind | Kế thừa BaseServiceProvider và điền năm phương thức |
| Mỗi gói đặt tên mục cấu hình một kiểu | ConfigRepository dùng cùng bộ tên cho tất cả |
| Bộ phận hỗ trợ phải hỏi đang cài gói nào | Lệnh hitechcloud:about liệt kê ngay |

## Gói con được thừa hưởng gì

<img src="images/features-vi.png" alt="Service provider; Chuyển cấu hình; Middleware webhook; hitechcloud:about">

## Gói sản phẩm khởi động ra sao

<img src="images/flow-vi.png" alt="Nhận gói → Cấu hình → Client → Lệnh">

## Các lớp trong src

| Thành phần | Nhiệm vụ |
| --- | --- |
| BaseServiceProvider | Provider trừu tượng để gói sản phẩm kế thừa |
| ConfigRepository | Chuyển mảng cấu hình thành tuỳ chọn SDK |
| Http\WebhookMiddleware | Trả 401 dạng JSON khi chữ ký sai |
| PackageRegistry | Gom các gói đã cài cho lệnh about |
| CoreServiceProvider | Đăng ký chính gói nền |

## Viết một gói trên nền này

1. Thêm hitechcloud/laravel-core vào gói của bạn
2. Kế thừa BaseServiceProvider
3. Thêm tệp cấu hình và khai báo provider trong composer.json

```bash
# in a Laravel package of your own
composer require hitechcloud/laravel-core:^0.1

# in an application, install a product package instead
composer require hitechcloud/sender-laravel:^0.1
php artisan hitechcloud:about
```

## Điều cần biết

- **Không dùng trực tiếp.** Trong ứng dụng, hãy cài gói của sản phẩm bạn cần
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ; Composer chặn vì cảnh báo bảo mật trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-laravel-core-vi.pdf)
