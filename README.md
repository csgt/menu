# Menu

This package generates the menu markup for [`@csgt/sidebar`](https://github.com/csgt/sidebar) based on the permissions the user has for their role. From `^9.0` it renders only the sidebar markup. Use `^8.0` for AdminLTE.

| Package Version | Menu markup       | Bootstrap Version | Tree structure |
| --------------- | ----------------- | ----------------- | -------------- |
| 5.5.x           | AdminLTE 2.3      | 3                 | ids            |
| 5.8.x           | AdminLTE 3.4      | 4                 | ids            |
| 5.9.x           | AdminLTE 4.0-alpha| 4                 | ids            |
| ^7.0            | AdminLTE 3.4, 4.0-alpha | 4, 5        | names          |
| ^8.0            | AdminLTE 4.0.0-rc4 | 5                | names          |
| ^9.0            | `@csgt/sidebar`   | 5.3               | ids or names   |

## Usage

```php
$html = (new \Csgt\Menu\Menu)->getMenu($collection);
```

`$collection` is a Laravel collection of arrays. The tree structure is detected from the first item, so both structures work on the same version.

**Ids** (`parent_id` is `0` for root items):

```php
['id' => 2, 'parent_id' => 1, 'name' => 'Products', 'route' => 'inventory.products.index', 'icon' => 'fas fa-box', 'params' => null]
```

**Names** (`parent_route` is `null` for root items):

```php
['route' => 'inventory.products.index', 'parent_route' => 'inventory', 'name' => 'Products', 'icon' => 'fas fa-box', 'has_children' => false]
```

`params` is optional and is passed to `route()`. `name` goes through `__()`, so it can be a translation key. The link whose `route` equals `session('menu-selected')` gets the `active` class and `aria-current="page"`, and its ancestors are rendered open.

## Markup

The markup is final: it already has the Bootstrap Collapse attributes, the carets, the open branches (every ancestor of the active link) and `aria-current`. The browser does not rewrite it, so the menu does not shift on load.

```html
<li class="nav-item">
    <button type="button" class="nav-link w-100 text-start d-flex align-items-baseline gap-2"
        data-bs-toggle="collapse" data-bs-target="#csgt-menu-branch-1" aria-controls="csgt-menu-branch-1" aria-expanded="true">
        <i class="nav-icon fas fa-box"></i><span>Inventory</span><span class="dropdown-toggle ms-auto" aria-hidden="true"></span>
    </button>
    <ul id="csgt-menu-branch-1" class="nav flex-column flex-nowrap collapse show ms-3 ps-2 border-start" data-bs-parent="[data-csgt-sidebar-menu]">
        <li class="nav-item"><a href="/products" class="nav-link d-flex align-items-baseline gap-2 active" aria-current="page"><span>Products</span></a></li>
    </ul>
</li>
```

Render it inside `<ul class="nav nav-pills flex-column flex-nowrap" data-csgt-sidebar-menu>`. The `data-csgt-sidebar-menu` attribute is also the accordion parent, so only one branch per level stays open. Bootstrap's JavaScript (Collapse) must be loaded. Use it with `@csgt/sidebar`, which only needs `@csgt/sidebar/sidebar.css` and the optional `SidebarSearch`.

## `@csgt/sidebar` 5 (Vue layout)

`@csgt/sidebar` ^5 does not use this markup: `<csgt-layout>` renders the menu in Vue from the JSON that `\Csgt\Utils\Menu::nodes()` (`csgt/utils` ^10.1) returns. `getMenu()` is still the way to get server-rendered HTML for `@csgt/sidebar` 4, or for the `#menu` slot of `<csgt-layout>` when an app needs custom menu HTML.

Translations are published to `lang/vendor/csgtmenu` (`app()->langPath()`), no longer to `resources/lang/vendor/csgtmenu`, from `^9.0.2`.

## Upgrading from ^8.0

- `getMenu()` no longer renders AdminLTE markup (`<p>` labels, `nav-arrow`, `has-treeview`, inline margins).
- The `use_trans` config option is not used; labels always go through `__()`.
