<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | This array contains all the locales that your application supports.
    | The key is the locale code and the value is the display name.
    |
    */

    'supported_locales' => [
        'fr' => ['label' => 'Français', 'language' => 'fr'],
        'en' => ['label' => 'English', 'language' => 'en'],
    ],


    /*
    |--------------------------------------------------------------------------
    | Route Parameter Name
    |--------------------------------------------------------------------------
    |
    | The route prefix parameter name used for the locale in URLs.
    | Example: /{locale}/about or /{lang}/about
    |
    */

    'route_parameter' => 'locale',

    /*
    |--------------------------------------------------------------------------
    | Locale DTO Class
    |--------------------------------------------------------------------------
    |
    | The class used to represent locale data. You can extend the default
    | Locale class to add custom methods or properties.
    |
    */

    'locale_class' => \Mikemenard\Localization\Locale::class,
];
