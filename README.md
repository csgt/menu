# CSGT Menu

Configurable Bootstrap menu rendering for Laravel 5 through 13.

## Requirements

- PHP 5.5.9 or newer
- Laravel 5.1 through 13

## Installation

Install the package with Composer:

```bash
composer require csgt/menu
```

Laravel 5.5 and newer discover the provider and `Menu` alias automatically. On
Laravel 5.1 through 5.4, add `Csgt\Menu\MenuServiceProvider` to the `providers`
array and `Csgt\Menu\Menu` as the `Menu` alias in `config/app.php`.

Publish optional package resources with the tags `config`, `lang`, or
`migrations`:

```bash
php artisan vendor:publish --provider="Csgt\Menu\MenuServiceProvider" --tag=config
```

## Usage

Menu items may be arrays or objects. The field mapping is configurable in
`csgtmenu.php`.

```php
$items = array(
    array(
        'menuid' => 1,
        'padreid' => 0,
        'nombre' => 'Reports',
        'ruta' => 'reports.index',
        'icono' => 'glyphicon-list',
    ),
);

$html = (new Csgt\Menu\Menu())->generarMenu($items);
```

An empty route creates a parent dropdown, `/` creates a direct home link, and
other values are resolved as named Laravel routes.

## Development

```bash
composer test
composer format:check
composer format
```

`composer format:check` enforces PSR-12 for PHP sources. Blade templates are
excluded because Blade markup is not plain PHP.

## License

This package is available under the MIT License.
