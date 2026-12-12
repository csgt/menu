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

`params` is optional and is passed to `route()`. `name` goes through `__()`, so it can be a translation key. The link whose `route` equals `session('menu-selected')` gets the `active` class.

## Markup

```html
<li class="nav-item">
    <a href="#" class="nav-link"><i class="nav-icon fas fa-box"></i><span>Inventory</span></a>
    <ul class="nav-treeview">
        <li class="nav-item"><a href="/products" class="active nav-link"><span>Products</span></a></li>
    </ul>
</li>
```

Render it inside `<ul data-csgt-sidebar-menu>` and call `enhanceSidebarMenu` from `@csgt/sidebar`. The adapter adds the collapse behaviour and carets, and opens the ancestors of the `.active` link.

## Upgrading from ^8.0

- `getMenu()` no longer renders AdminLTE markup (`<p>` labels, `nav-arrow`, `has-treeview`, inline margins).
- The `use_trans` config option is not used; labels always go through `__()`.
