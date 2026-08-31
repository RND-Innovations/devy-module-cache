# DeVy Cache Module

Site-wide caching module for the **DeVy Framework**.

The Cache module provides centralized caching controls for DeVy applications, allowing caching behavior to be managed across pages, media, assets, and modules.

## Requirements

* PHP 8.3+
* DeVy Core `^1.0`

## Installation

The Cache module is installed by the **DeVy Installer**.

It is placed in the application's modules directory:

```text
modules/
└── Cache/
```

Manual installation is not recommended unless you are developing or testing the module.

## Module Structure

The module follows the standard DeVy module structure:

```text
Cache/
├── src/
│   ├── Controllers/
│   └── Services/
├── module.php
├── composer.json
├── README.md
└── LICENSE
```

## Namespace

The module uses the following PHP namespace:

```php
DeVy\Modules\Cache
```

The physical module directory is:

```text
modules/Cache/
```

The directory name and PHP namespace are intentionally separate.

## Features

The Cache module provides centralized caching functionality for DeVy applications, including:

* Site-wide cache management
* Page caching controls
* Media caching controls
* Asset caching controls
* Module caching controls
* Cache management through the administrative interface
* Centralized cache configuration
* Cache services for use by other DeVy modules

The module is designed to provide a consistent caching system across the DeVy framework and its modules.

## Development

Clone the DeVy framework and place this module in:

```text
modules/Cache/
```

After making changes to PHP classes, regenerate Composer's autoloader if necessary:

```bash
composer dump-autoload
```

## Compatibility

| DeVy Core | Cache Module |
| --------- | ------------ |
| 1.x       | 1.x          |

## License

This module is released under the MIT License.

See [LICENSE](LICENSE) for the full license text.

---

**DeVy Framework**
Developed by **RND Innovations**
