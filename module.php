<?php

use DeVy\Core\Modules\ModuleContext;

use DeVy\Modules\Cache\Services\CacheService;
use DeVy\Modules\Cache\Controllers\AdminCacheController;

return [

    /*
    |--------------------------------------------------------------------------
    | Metadata
    |--------------------------------------------------------------------------
    */

    'meta' => [
        'name' => 'Cache Manager',
        'description' => 'Official DeVy module to control site-wide caching for pages, media, assets, and modules.',
        'version' => '1.0.0',
        'author' => 'RND Innovations',
        'website' => 'https://rndvn.com',
        'license' => 'MIT',
        'icon' => 'cache',        
        'namespace' => 'DeVy\\Modules\\Cache',
        'requires' => [
            'framework' => '^1.0',
            'modules' => ['Admin'],
            'php' => '^8.3'
        ]
    ],


    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */

    'register' => function (ModuleContext $ctx) {

        $ctx->singleton(
            CacheService::class,
            fn() => new CacheService(
                $ctx->path()
            )
        );

        $ctx->controller(
            AdminCacheController::class
        );

    },

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    'boot' => function (ModuleContext $ctx) {

        /*
        |--------------------------------------------------------------------------
        | Routes
        |--------------------------------------------------------------------------
        */

        $ctx->adminRoutes(function ($r) {

            $r->add([
                'name' => 'admin.cache',
                'method' => 'GET',
                'uri' => '/cache',
                'action' => [
                    AdminCacheController::class,
                    'index'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.pages',
                'method' => 'GET',
                'uri' => '/cache/pages',
                'action' => [
                    AdminCacheController::class,
                    'pages'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.pages.view',
                'method' => 'GET',
                'uri' => '/cache/pages/{path:.+}',
                'action' => [
                    AdminCacheController::class,
                    'pages'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.media',
                'method' => 'GET',
                'uri' => '/cache/media',
                'action' => [
                    AdminCacheController::class,
                    'media'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.media.view',
                'method' => 'GET',
                'uri' => '/cache/media/{path:.+}',
                'action' => [
                    AdminCacheController::class,
                    'media'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.modules',
                'method' => 'GET',
                'uri' => '/cache/modules',
                'action' => [
                    AdminCacheController::class,
                    'modules'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.modules.view',
                'method' => 'GET',
                'uri' => '/cache/modules/{path:.+}',
                'action' => [
                    AdminCacheController::class,
                    'modules'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.clear.all',
                'method' => 'POST',
                'uri' => '/cache/clear-all',
                'action' => [
                    AdminCacheController::class,
                    'clearAll'
                ]
            ]);

            $r->add([
                'name' => 'admin.cache.delete',
                'method' => 'POST',
                'uri' => '/cache/delete',
                'action' => [
                    AdminCacheController::class,
                    'delete'
                ]
            ]);

        });

        /*
        |--------------------------------------------------------------------------
        | Navigation
        |--------------------------------------------------------------------------
        */

        $ctx->addAdminNavigation(
            'Cache',
            'admin.cache',
            'cache',
            7,
            'admin.cache.view'
        );


        $ctx->configSchema(
            __DIR__ . '/src/Config/cache_schema.php'
        );

    }

];