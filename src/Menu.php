<?php

namespace Csgt\Menu;

class Menu
{
    protected $texto = '';

    protected $matriz = array();

    protected function generarNivel($aID, $aNivel)
    {
        if (!isset($this->matriz[$aID])) {
            return;
        }

        $primero = true;

        foreach ($this->matriz[$aID] as $item) {
            if ($aNivel === 1) {
                $estiloUL = 'nav navbar-nav';
                $estiloLI = 'dropdown';
            } else {
                $estiloUL = 'dropdown-menu';
                $estiloLI = 'dropdown-submenu';
            }

            $titulo = config('csgtmenu.usarLang') === true
                ? trans('csgtmenu::titulos.' . $item['titulo'])
                : $item['titulo'];

            if ($primero) {
                $this->texto .= "<ul class='" . $estiloUL . "'>";
            }

            $this->texto .= "<li class='csgtmenu" . $item['menuid']
                . ($item['ruta'] === '' ? ' ' . $estiloLI : '') . "'>";

            $icon = '<span class="glyphicon ' . $item['icono'] . '"></span>';

            if ($item['ruta'] === '') {
                if ($aNivel === 1) {
                    $this->texto .= "<a class='dropdown-toggle' data-toggle='dropdown' href='#'>";
                    $this->appendIcon($item, $icon);
                    $this->texto .= $titulo . "<b class='caret'></b></a>";
                } else {
                    $this->texto .= "<a tabindex='-1' href='#'>";
                    $this->appendIcon($item, $icon);
                    $this->texto .= $titulo . '</a>';
                }

                $this->generarNivel($item['menuid'], $aNivel + 1);
            } elseif ($item['ruta'] === '/') {
                $this->texto .= "<a href='/'>";
                $this->appendIcon($item, $icon);
                $this->texto .= $titulo . '</a>';
            } else {
                $this->texto .= "<a href='" . route($item['ruta']) . "'>";
                $this->appendIcon($item, $icon);
                $this->texto .= $titulo . '</a>';
            }

            $this->texto .= '</li>';
            $primero = false;
        }

        if (!$primero) {
            $this->texto .= '</ul>';
        }
    }

    protected function appendIcon(array $item, $icon)
    {
        if ($item['icono'] !== '') {
            $this->texto .= $icon;
        }
    }

    public function generarMenu($aMenuItems)
    {
        $this->texto = '';
        $this->matriz = array();

        if (count($aMenuItems) === 0) {
            return view('csgtmenu::menutemplate')->with('elMenu', '&nbsp;')->render();
        }

        foreach ($aMenuItems as $menuItem) {
            $menuItem = (object) $menuItem;
            $padreID = (int) $menuItem->padreid;
            $item = array();

            foreach (config('csgtmenu.campos') as $key => $field) {
                $item[$key] = $menuItem->$field;
            }

            $this->matriz[$padreID][] = $item;
        }

        $this->generarNivel(0, 1);

        return view('csgtmenu::menutemplate')->with('elMenu', $this->texto)->render();
    }
}
