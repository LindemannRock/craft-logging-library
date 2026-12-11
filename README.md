![Logging Library](docs/images/hero.webp)

# Logging Library for Craft CMS

[![Latest Version](https://img.shields.io/packagist/v/lindemannrock/craft-logging-library.svg)](https://packagist.org/packages/lindemannrock/craft-logging-library)
[![Craft CMS](https://img.shields.io/badge/Craft%20CMS-5.12.6%2B-orange.svg)](https://craftcms.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net/)
[![License](https://img.shields.io/packagist/l/lindemannrock/craft-logging-library.svg)](LICENSE.md)

A reusable logging library for Craft CMS plugins that provides consistent logging, dedicated log files, and a built-in log viewer interface.

## Features

- **Dedicated Log Files** — each plugin gets its own daily log files in `storage/logs/`
- **Built-in Log Viewer** — web interface for viewing, filtering, searching, and downloading logs
- **Standalone System Log Viewer** — browse all Craft, plugin, and PHP logs from one interface
- **Runtime Logs** — bounded Redis/Craft-cache view of recent log activity for edge/ephemeral hosting where log files don't persist
- **Source-Aware Capture Filters** — select readable source names or enter custom category patterns to include or exclude runtime messages
- **Control Panel Section** — access the standalone viewer from **Logging Library → All Logs** when the CP section is enabled
- **Control Panel Settings** — runtime capture, file-viewer availability, display name, menu visibility, page size, and timestamps, with per-option config overrides
- **LoggingTrait** — drop-in trait with `logInfo()`, `logWarning()`, `logError()`, `logDebug()`
- **LoggingService API** — direct logging, log statistics, recent entries, and cleanup
- **High Performance Caching** — indexed file-based cache for large log viewer pages, with ArrayQuery compatibility for API callers
- **Multi-Format Parsing** — automatically detects plugin, Craft CMS, and PHP error log formats
- **Edge Detection** — auto-hides file-based viewers when Craft reports ephemeral storage or Servd identifies the project
- **Monolog Integration** — uses Craft 5's Monolog system with proper PSR-3 standards
- **Configurable** — customizable log levels, retention, and sidebar menus, with separate file-log, runtime-log, and settings permissions

On ephemeral hosts such as Craft Cloud, and on Servd, automatic suppression affects file-based viewers only. Craft/Yii logging and Logging Library's dedicated Monolog targets continue unchanged. Logging Library does not import a hosting provider's centralized log feed into Craft; the file-based CP viewer reads local `storage/logs/` files only.

For recent-activity visibility in the CP on those platforms, enable the bounded **Runtime Logs** view under **Settings → Runtime Logs** or through `config/logging-library.php`. Runtime Logs remain opt-in and do not replace the host's logging dashboard.

## Requirements

- Craft CMS 5.12.6+
- PHP 8.2+
- [LindemannRock Plugin Base](https://github.com/LindemannRock/craft-plugin-base) 5.41.1+ (required by Composer)

## Installation

### Composer

```bash
composer require lindemannrock/craft-logging-library && php craft plugin/install logging-library
```

### DDEV

```bash
ddev composer require lindemannrock/craft-logging-library && ddev craft plugin/install logging-library
```

## Documentation

Full documentation is available in the [docs](docs/) folder.

## Support

- **Issues**: [GitHub Issues](https://github.com/LindemannRock/craft-logging-library/issues)
- **Email**: [support@lindemannrock.com](mailto:support@lindemannrock.com)

## License

This plugin is licensed under the MIT License. See [LICENSE.md](LICENSE.md) for details.

---

Developed by [LindemannRock](https://lindemannrock.com)
