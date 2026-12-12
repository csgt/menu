<?php
namespace Csgt\Menu;

class Menu
{
    protected $text;

    /**
     * Renders the menu markup expected by @csgt/sidebar.
     *
     * Two tree structures are supported and detected automatically:
     *  - ids:   items with `id` and `parent_id` (root items have parent_id 0)
     *  - names: items with `route`, `parent_route` and `has_children` (root items have a null parent_route)
     */
    public function getMenu($aCollection)
    {
        $this->text = '';
        $byName = array_key_exists('parent_route', (array) $aCollection->first());

        $this->level($aCollection, $byName, $byName ? null : 0);

        return $this->text;
    }

    private function level($aCollection, $byName, $aParent)
    {
        $parentKey = $byName ? 'parent_route' : 'parent_id';
        $idKey     = $byName ? 'route' : 'id';

        foreach ($aCollection->where($parentKey, $aParent) as $level) {
            $hasChildren = $byName
                ? (bool) $level['has_children']
                : $aCollection->where('parent_id', $level['id'])->isNotEmpty();

            $this->item($level, $hasChildren);
            $this->level($aCollection, $byName, $level[$idKey]);
            $this->text .= ($hasChildren ? '</ul>' : '') . '</li>';
        }
    }

    private function item($level, $hasChildren)
    {
        $class = '';
        if ($hasChildren) {
            $href = '#';
        } else {
            $href = route($level['route'], $level['params'] ?? []);
            if (session()->get('menu-selected') == $level['route']) {
                $class = 'active ';
            }
        }

        $icon = ($level['icon'] ?? '') != '' ? '<i class="nav-icon ' . $level['icon'] . '"></i>' : '';

        $this->text .= '<li class="nav-item"><a href="' . $href . '" class="' . $class . 'nav-link">' . $icon
            . '<span>' . __($level['name']) . '</span></a>' . ($hasChildren ? '<ul class="nav-treeview">' : '');
    }
}
