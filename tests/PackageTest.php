<?php

namespace Csgt\Menu\Tests;

use Csgt\Menu\Menu;
use Csgt\Menu\MenuServiceProvider;
use Orchestra\Testbench\TestCase;

class PackageTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return array(MenuServiceProvider::class);
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['router']->get('/', array('as' => 'index.index', 'uses' => function () {
            return 'Home';
        }));
        $app['router']->get('/reports', array('as' => 'reports.index', 'uses' => function () {
            return 'Reports';
        }));
    }

    public function testProviderLoadsPackageResourcesAndConfiguration()
    {
        $this->app->setLocale('en');

        $this->assertTrue(config('csgtmenu.usarRoles'));
        $this->assertTrue(view()->exists('csgtmenu::menutemplate'));
        $this->assertSame('Home', trans('csgtmenu::titulos.inicio'));
        $this->assertTrue(class_exists('Menu'));
    }

    public function testItRendersNestedMenuItemsAndNamedRoutes()
    {
        config(array('csgtmenu.rendernombremenu' => false));

        $html = (new Menu())->generarMenu(array(
            $this->menuItem(1, 0, 'Reports', ''),
            $this->menuItem(2, 1, 'Overview', 'reports.index'),
        ));

        $this->assertTrue(strpos($html, "class='csgtmenu1 dropdown'") !== false);
        $this->assertTrue(strpos($html, "class='dropdown-menu'") !== false);
        $this->assertTrue(strpos($html, "href='http://localhost/reports'") !== false);
    }

    public function testItResetsStateBetweenRenders()
    {
        config(array('csgtmenu.rendernombremenu' => false));
        $menu = new Menu();

        $menu->generarMenu(array($this->menuItem(1, 0, 'First', '/')));
        $html = $menu->generarMenu(array($this->menuItem(2, 0, 'Second', '/')));

        $this->assertTrue(strpos($html, 'Second') !== false);
        $this->assertFalse(strpos($html, 'First') !== false);
    }

    public function testItHandlesParentsWithoutChildren()
    {
        config(array('csgtmenu.rendernombremenu' => false));

        $html = (new Menu())->generarMenu(array(
            $this->menuItem(1, 0, 'Empty parent', ''),
        ));

        $this->assertTrue(strpos($html, 'Empty parent') !== false);
    }

    private function menuItem($id, $parentId, $name, $route)
    {
        return array(
            'menuid' => $id,
            'padreid' => $parentId,
            'nombre' => $name,
            'ruta' => $route,
            'icono' => '',
        );
    }
}
