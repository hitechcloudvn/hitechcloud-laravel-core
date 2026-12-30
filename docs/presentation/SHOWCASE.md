<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Laravel Core"></p>

# HiTechCloud Laravel Core: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

The shared service provider, config mapping and webhook middleware of our Laravel packages.

Download: [PowerPoint](hitechcloud-laravel-core-en.pptx) · [PDF](hitechcloud-laravel-core-en.pdf)

## A product package in one small class

| Before | With this project |
| --- | --- |
| Every package repeats publishing, merging and binding code | Extend BaseServiceProvider and fill in five methods |
| Config keys are named differently in each package | ConfigRepository maps the same keys for all of them |
| Support has to ask which packages are installed | hitechcloud:about lists them |

## What a package inherits

<img src="images/features-en.png" alt="Service provider; Config mapping; Webhook middleware; hitechcloud:about">

## How a product package starts

<img src="images/flow-en.png" alt="Discovery → Config → Client → Commands">

## Classes in src

| Part | What it does |
| --- | --- |
| BaseServiceProvider | Abstract provider that product packages extend |
| ConfigRepository | Turns the config array into SDK options |
| Http\WebhookMiddleware | 401 with JSON when the signature is wrong |
| PackageRegistry | Collects the installed packages for the about command |
| CoreServiceProvider | Registers the core itself |

## Build a package on it

1. Require hitechcloud/laravel-core in your package
2. Extend BaseServiceProvider
3. Add the config file and register the provider in composer.json

```bash
# in a Laravel package of your own
composer require hitechcloud/laravel-core:^0.1

# in an application, install a product package instead
composer require hitechcloud/sender-laravel:^0.1
php artisan hitechcloud:about
```

## Good to know

- **Not for direct use.** In an application, install the package of the product you need
- **Use Laravel 12.** Laravel 10 and 11 are end of life; Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-laravel-core-en.pdf)
