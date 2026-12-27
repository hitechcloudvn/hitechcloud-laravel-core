# Changelog

All notable changes to this project are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [0.1.0] - 2026-12-27

### Added
- `BaseServiceProvider`: merges and publishes the package configuration, registers the SDK client as a singleton with a container alias, registers package commands.
- `ConfigRepository`: maps configuration values to SDK client options.
- `Http\WebhookMiddleware`: verifies webhook signatures from the raw body, answers 401 JSON on failure and stores the event in the request attributes.
- `hitechcloud:about` Artisan command listing installed HiTechCloud packages.
- Support for Laravel 10, 11 and 12 on PHP 8.2+.
