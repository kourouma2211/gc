<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Path Configurations
    |--------------------------------------------------------------------------
    |
    | Définition des chemins pour les modèles, controllers, vues, etc.
    |
    */

    'path' => [
        'model'               => app_path('Models/'),
        'repository'          => app_path('Repositories/'),
        'schema_files'        => resource_path('model_schemas/'),
        'seeder'              => database_path('seeders/'),
        'database_seeder'     => database_path('seeders/DatabaseSeeder.php'),
        'controller'          => app_path('Http/Controllers/'),
        'api_controller'      => app_path('Http/Controllers/API/'),
        'request'             => app_path('Http/Requests/'),
        'routes'              => base_path('routes/web.php'),
        'api_routes'          => base_path('routes/api.php'),
        'views'               => resource_path('views/'),
        'tests'               => base_path('tests/'),
        'repository_test'     => base_path('tests/Repositories/'),
        'api_test'            => base_path('tests/APIs/'),
        'views_layouts'       => resource_path('views/layouts/'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Namespace Configurations
    |--------------------------------------------------------------------------
    |
    | Espace de nommage par défaut des classes générées.
    |
    */

    'namespace' => [
        'model'      => 'App\Models',
        'repository' => 'App\Repositories',
        'controller' => 'App\Http\Controllers',
        'api_controller' => 'App\Http\Controllers\API',
        'request'    => 'App\Http\Requests',
    ],

    /*
    |--------------------------------------------------------------------------
    | Template Configurations
    |--------------------------------------------------------------------------
    |
    | Indique quel template utiliser (AdminLTE, CoreUI, etc.).
    |
    */

    'templates' => 'adminlte-templates',

    /*
    |--------------------------------------------------------------------------
    | Options supplémentaires
    |--------------------------------------------------------------------------
    */

    'options' => [
        'softDelete'          => true,
        'timestamps'          => true,
        'save_schema_file'    => true,
        'localized'           => false,
        'repository_pattern'  => true,
        'resources'           => false,
        'factory'             => true,
        'seeder'              => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | API Options
    |--------------------------------------------------------------------------
    */

    'api' => [
        'prefix' => 'api',
        'version' => 'v1',
        'namespace' => 'App\Http\Controllers\API',
        'routes' => base_path('routes/api.php'),
    ],

];
