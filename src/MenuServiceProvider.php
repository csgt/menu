<?php

namespace Csgt\Menu;

use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'csgtmenu');
        $this->loadTranslationsFrom(__DIR__ . '/resources/lang', 'csgtmenu');

        if (!class_exists('Menu', false)) {
            class_alias('Csgt\Menu\Menu', 'Menu');
        }

        $this->publishes(array(
            __DIR__ . '/database/migrations' => $this->app->databasePath() . '/migrations',
        ), 'migrations');

        $this->publishes(array(
            __DIR__ . '/config/csgtmenu.php' => $this->app->configPath('csgtmenu.php'),
        ), 'config');

        $langPath = method_exists($this->app, 'langPath')
            ? $this->app->langPath('vendor/csgtmenu')
            : $this->app->basePath('resources/lang/vendor/csgtmenu');

        $this->publishes(array(
            __DIR__ . '/resources/lang' => $langPath,
        ), 'lang');
    }

    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/config/csgtmenu.php', 'csgtmenu');
    }
}
