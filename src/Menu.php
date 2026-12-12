<?php
namespace Csgt\Menu;

class Menu
{
    protected $branches = 0;

    /**
     * Renders the final markup for @csgt/sidebar, so the browser has nothing to rewrite.
     * Render it inside <ul data-csgt-sidebar-menu> and let Bootstrap Collapse handle the toggling.
     *
     * Two tree structures are supported and detected automatically:
     *  - ids:   items with `id` and `parent_id` (root items have parent_id 0)
     *  - names: items with `route`, `parent_route` and `has_children` (root items have a null parent_route)
     */
    public function getMenu($aCollection)
    {
        $this->branches = 0;
        $byName = array_key_exists('parent_route', (array) $aCollection->first());

        return $this->level($aCollection, $byName, $byName ? null : 0, '[data-csgt-sidebar-menu]', $active);
    }

    private function level($aCollection, $byName, $aParent, $parentSelector, &$active)
    {
        $parentKey = $byName ? 'parent_route' : 'parent_id';
        $idKey     = $byName ? 'route' : 'id';
        $html      = '';

        foreach ($aCollection->where($parentKey, $aParent) as $level) {
            $hasChildren = $byName
                ? (bool) $level['has_children']
                : $aCollection->where('parent_id', $level['id'])->isNotEmpty();

            $html .= $hasChildren
                ? $this->branch($aCollection, $byName, $level, $parentSelector, $active)
                : $this->leaf($level, $active);
        }

        return $html;
    }

    private function leaf($level, &$active)
    {
        $isActive = session()->get('menu-selected') == $level['route'];
        $active   = $active || $isActive;

        return '<li class="nav-item"><a href="' . route($level['route'], $level['params'] ?? []) . '" class="nav-link d-flex align-items-baseline gap-2'
            . ($isActive ? ' active" aria-current="page' : '') . '">' . $this->label($level) . '</a></li>';
    }

    private function branch($aCollection, $byName, $level, $parentSelector, &$active)
    {
        $id        = 'csgt-menu-branch-' . ++$this->branches;
        $hasActive = false;
        $children  = $this->level($aCollection, $byName, $level[$byName ? 'route' : 'id'], '#' . $id, $hasActive);
        $active    = $active || $hasActive;

        return '<li class="nav-item"><button type="button" class="nav-link w-100 text-start d-flex align-items-baseline gap-2' . ($hasActive ? '' : ' collapsed')
            . '" data-bs-toggle="collapse" data-bs-target="#' . $id . '" aria-controls="' . $id . '" aria-expanded="' . ($hasActive ? 'true' : 'false') . '">'
            . $this->label($level) . '<span class="dropdown-toggle ms-auto" aria-hidden="true"></span></button>'
            . '<ul id="' . $id . '" class="nav flex-column flex-nowrap collapse' . ($hasActive ? ' show' : '') . ' ms-3 ps-2 border-start" data-bs-parent="' . $parentSelector . '">'
            . $children . '</ul></li>';
    }

    private function label($level)
    {
        $icon = ($level['icon'] ?? '') != '' ? '<i class="nav-icon ' . $level['icon'] . '"></i>' : '';

        return $icon . '<span>' . __($level['name']) . '</span>';
    }
}
