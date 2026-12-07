<p align="center">
  <a href="https://larazeus.com/delia">
    <img src="https://larazeus.com/images/lara-zeus-delia.webp?v=1" alt="Lara Zeus Delia" />
  </a>
</p>

<h3 align="center">A bookmark manager for your Filament resources.</h3>

<p align="center">
  <a href="https://demo.larazeus.com">Live Demo</a>
  ·
  <a href="https://larazeus.com/delia">Documentation</a>
  ·
  <a href="https://discord.com/channels/883083792112300104/1282762546134384640">Discord</a>
  ·
  <a href="https://github.com/lara-zeus/delia/issues">Report Issue</a>
</p>

<p align="center">

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lara-zeus/delia.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/delia)
[![Tests](https://img.shields.io/github/actions/workflow/status/lara-zeus/delia/run-tests.yml?label=tests&style=flat-square&branch=3.x)](https://github.com/lara-zeus/delia/actions?query=workflow%3Arun-tests+branch%3A3.x)
[![Code Style](https://img.shields.io/github/actions/workflow/status/lara-zeus/delia/fix-php-code-style-issues.yml?label=code-style&style=flat-square&branch=3.x)](https://github.com/lara-zeus/delia/actions?query=workflow%3Afix-php-code-style-issues+branch%3A3.x)
[![Total Downloads](https://img.shields.io/packagist/dt/lara-zeus/delia.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/delia)
[![Total Stars](https://img.shields.io/github/stars/lara-zeus/delia?style=flat-square)](https://github.com/lara-zeus/delia)
[![Plumb score](https://plumbphp.dev/badges/lara-zeus/delia/composite.svg)](https://plumbphp.dev/lara-zeus/delia)

</p>

<p align="center">
  <em>If you find Delia useful, please consider giving it a star ⭐</em>
</p>

---

## Table of Contents

- [Overview](#overview)
- [Support Filament](#support-filament)
- [Features](#features)
- [Compatibility & Requirements](#compatibility--requirements)
- [Quick Start](#quick-start)
- [Testing & Quality Checks](#testing--quality-checks)
- [Support & Community](#support--community)
- [Contributing & Security](#contributing--security)
- [Credits & License](#credits--license)

---

## Overview

**Lara Zeus Delia** is built on the [TALL stack](https://tallstack.dev/) and [Filament](https://filamentphp.com). It provides a bookmark manager for your Filament resources so users can save and quickly access their most important pages and records.

---

## Support Filament

<a href="https://github.com/sponsors/danharrin">
  <img alt="Sponsor Filament" src="https://larazeus.com/images/filament-sponsor-banner.webp" />
</a>

---

## Features

### Bookmark Management
- **Resource Bookmarks** — Add any Filament resource or page to your personal bookmarks.
- **Top Bar Quick Access** — Access your saved bookmark list directly from the Filament top bar.
- **Dashboard Widget** — Includes a built-in widget to display bookmarked items on your dashboard.

### Developer Experience
- **Configurable Render Hooks** — Customize where the bookmark toggle icon and top bar list appear.
- **Events & Extensibility** — Dispatches `BookmarkAdded` and `BookmarkRemoved` events for custom workflows.

---

## Compatibility & Requirements

| Delia Version | Filament Version |
| :--- | :--- |
| `v3.x` | `v5.x` |
| `v2.x` | `v4.x` |
| `v1.x` | `v3.x` |

- **PHP**: `^8.2`

---

## Quick Start

> [!TIP]
> Want a pre-configured starter project? Check out the [Zeus Starter Kit](https://github.com/lara-zeus/zeus).

### 1. Install via Composer

```bash
composer require lara-zeus/delia
php artisan delia:install
```

### 2. Register the Plugin in Your Filament Panel

Add `DeliaPlugin::make()` to your panel provider (e.g. `AdminPanelProvider`):

```php
use LaraZeus\Delia\DeliaPlugin;

->plugins([
    DeliaPlugin::make(),
])
```

### 3. Open Delia

Visit `/admin` to manage your bookmarks in the Filament panel and toggle bookmarks from the top bar or resource pages.

For configuration, publishing, and customization options, see the **[Full Documentation](https://larazeus.com/delia)**.

---

## Testing & Quality Checks

To run the test suite, static analysis, and code-style checks locally:

```bash
# Run Pest test suite and PHPStan
composer test

# Run Pest test suite only
composer test:pest

# Run PHPStan / Larastan static analysis
composer test:phpstan

# Check & format code style with Laravel Pint
composer pint
```

---

## Support & Community

- **Documentation**: [larazeus.com/delia](https://larazeus.com/delia)
- **Live Demo**: [demo.larazeus.com](https://demo.larazeus.com)
- **Discord**: [Join our Discord channel](https://discord.com/channels/883083792112300104/1282762546134384640)
- **GitHub Issues**: [Open an issue](https://github.com/lara-zeus/delia/issues)
- **Contact**: [larazeus.com/contact-us](https://larazeus.com/contact-us)

---

## Contributing & Security

- **Changelog**: See [CHANGELOG.md](CHANGELOG.md) for recent releases and changes.
- **Contributing**: See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on submitting pull requests.
- **Security**: If you discover a security vulnerability, please email `info@larazeus.com` instead of using the public issue tracker.

---

## Credits & License

- [Lara Zeus (Ash)](https://github.com/atmonshi)
- [All Contributors](../../contributors)

Licensed under the **MIT License**. See [LICENSE.md](LICENSE.md) for details.
