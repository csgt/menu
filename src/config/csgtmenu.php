<?php

return array(
    /*
    |--------------------------------------------------------------------------
    | Use roles
    |--------------------------------------------------------------------------
    |
    | Determines whether menus and access controls are restricted by the
    | permissions assigned to a user's role.
    |
    */
    'usarRoles' => true,

    /*
    |--------------------------------------------------------------------------
    | Use translations
    |--------------------------------------------------------------------------
    |
    | When enabled, menu titles are treated as translation keys from the
    | package's titulos language file.
    |
    */
    'usarLang' => false,

    /*
    |--------------------------------------------------------------------------
    | User name
    |--------------------------------------------------------------------------
    |
    | Display the authenticated user's name in the menu when available.
    |
    */
    'rendernombremenu' => true,

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    */
    'logo' => array(
        'imagen' => '/images/logo-menu.png',
        'alt' => 'Logo',
        'ruta' => 'index.index',
    ),

    /*
    |--------------------------------------------------------------------------
    | Profile, help, and about links
    |--------------------------------------------------------------------------
    */
    'editprofile' => true,
    'editprofileurl' => 'perfil/editar',
    'viewhelp' => false,
    'viewhelpurl' => 'ayuda',
    'viewabout' => false,
    'viewabouturl' => 'about',

    /*
    |--------------------------------------------------------------------------
    | Menu item field mapping
    |--------------------------------------------------------------------------
    |
    | Keys are the fields expected by the renderer and values are the fields
    | supplied by the application.
    |
    */
    'campos' => array(
        'titulo' => 'nombre',
        'ruta' => 'ruta',
        'icono' => 'icono',
        'menuid' => 'menuid',
        'padreid' => 'padreid',
    ),

    /*
    |--------------------------------------------------------------------------
    | Navbar CSS classes
    |--------------------------------------------------------------------------
    */
    'estilos' => 'navbar navbar-default',
);
