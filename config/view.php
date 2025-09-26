<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Here you may specify an array of paths that should be checked for
    | your views. The first path will be checked first, then the next, and
    | so on. You may also specify multiple view paths.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | This is the path where all the compiled Blade views are stored. 
    | You can change it if you want to store compiled views in a different location.
    |
    */

    'compiled' => env('VIEW_COMPILED_PATH', realpath(storage_path('framework/views'))),

    /*
    |--------------------------------------------------------------------------
    | Blade Compilers
    |--------------------------------------------------------------------------
    |
    | The Blade compiler will compile Blade templates into PHP code that can be
    | executed efficiently. You can configure the compilers here if necessary.
    |
    */

    'compilers' => [
        'blade.compiler' => \Illuminate\View\Compilers\BladeCompiler::class,
    ],
];
