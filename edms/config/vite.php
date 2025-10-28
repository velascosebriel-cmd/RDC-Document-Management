<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Vite Manifest Path
    |--------------------------------------------------------------------------
    |
    | Here you may specify the path to the Vite manifest file. This is used
    | by Laravel to determine where your built assets are located when
    | running in production.
    |
    */

    'manifest' => public_path('build/.vite/manifest.json'),

    /*
    |--------------------------------------------------------------------------
    | Build Path
    |--------------------------------------------------------------------------
    |
    | The directory inside "public" where your Vite build files are placed.
    | This defaults to "build", but you may change it if needed.
    |
    */

    'build_path' => 'build',
];
