<?php

namespace DeVy\Modules\Cache\Controllers;

use DeVy\Core\Container;

use DeVy\Core\Http\{
    Router,
    Controller,
    Request,
    Response
};

use DeVy\Core\Services\{
    ToastService
};

use DeVy\Modules\Cache\Services\CacheService;

class AdminCacheController extends Controller
{
    protected CacheService $cache;

    protected ToastService $toast;

    public function __construct(
        Container $container
    ) {
        parent::__construct($container);

        $this->cache = $this->service(
            CacheService::class
        );

        $this->toast = $this->service(
            ToastService::class
        );
    }

    /**
     * ----------------------------------------
     * OVERVIEW
     * ----------------------------------------
     */
    public function index(
        array $params,
        Request $request
    ): Response {

        $router = $this->service(
            Router::class
        );

        return $this->view('@Cache/index.twig', [

            'page' => [
                'title' => 'Cache Manager'
            ],

            'routes' => [

                'pages' => $router->route(
                    'admin.cache.pages'
                ),

                'media' => $router->route(
                    'admin.cache.media'
                ),

                'modules' => $router->route(
                    'admin.cache.modules'
                ),

                'clear' => $router->route(
                    'admin.cache.clear.all'
                ),

            ]

        ]);
    }

    /**
     * ----------------------------------------
     * GENERIC VIEW HANDLER
     * ----------------------------------------
     */
    protected function renderViewer(
        string $type,
        string $basePath,
        string $title,
        array $params = []
    ): Response {

        $router = $this->service(
            Router::class
        );

        $path = trim(
            $params['path'] ?? '',
            '/'
        );

        /*
        |--------------------------------------------------------------------------
        | SANITIZE
        |--------------------------------------------------------------------------
        */

        $path = str_replace(
            ['..', '\\'],
            '',
            $path
        );

        $fullPath = $basePath .
            ($path ? '/' . $path : '');

        $items = $this->cache->list(
            $fullPath
        );

        return $this->view('@Cache/viewer.twig', [

            'items' => $items,

            'current_path' => $path,

            'base_path' => $basePath,

            'context' => $type,

            'page' => [
                'title' => $title
            ],

            'routes' => [

                'base' => $router->route(
                    "admin.cache.$type"
                ),

                'view' => $router->route(
                    "admin.cache.$type"
                ),

                'delete' => $router->route(
                    'admin.cache.delete'
                )

            ]

        ]);
    }

    /**
     * ----------------------------------------
     * PAGES CACHE
     * ----------------------------------------
     */
    public function pages(
        array $params,
        Request $request
    ): Response {

        return $this->renderViewer(

            'pages',

            $this->cache->getPagesPath(),

            'Pages Cache',

            $params

        );
    }

    /**
     * ----------------------------------------
     * MEDIA CACHE
     * ----------------------------------------
     */
    public function media(
        array $params,
        Request $request
    ): Response {

        return $this->renderViewer(

            'media',

            $this->cache->getMediaPath(),

            'Media Cache',

            $params

        );
    }

    /**
     * ----------------------------------------
     * MODULE CACHE
     * ----------------------------------------
     */
    public function modules(
        array $params,
        Request $request
    ): Response {

        return $this->renderViewer(

            'modules',

            $this->cache->getModulesPath(),

            'Module Cache',

            $params

        );
    }

    /**
     * ----------------------------------------
     * DELETE
     * ----------------------------------------
     */
    public function delete(
        array $params,
        Request $request
    ): Response {

        $router = $this->service(
            Router::class
        );

        $path = (string) $request->input(
            'path',
            ''
        );

        $type = (string) $request->input(
            'type',
            'pages'
        );

        $current = (string) $request->input(
            'current',
            ''
        );

        if (!$path) {

            $this->toast->add(
                'Invalid path',
                'error'
            );

            return $this->redirectRoute(
                'admin.cache'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SAFE ROOTS
        |--------------------------------------------------------------------------
        */

        $allowedRoots = [

            $this->cache->getPagesPath(),

            $this->cache->getMediaPath(),

            $this->cache->getModulesPath(),

        ];

        $allowed = false;

        foreach ($allowedRoots as $root) {

            if (str_starts_with($path, $root)) {

                $allowed = true;

                break;
            }
        }

        if (!$allowed) {

            $this->toast->add(
                'Unauthorized path',
                'error'
            );

            return $this->redirectRoute(
                'admin.cache'
            );
        }

        if ($this->cache->delete($path)) {

            $this->toast->add(

                'Deleted: ' . basename($path),

                'success'

            );

        } else {

            $this->toast->add(

                'Failed to delete: ' . basename($path),

                'error'

            );
        }

        $baseRoute = $router->route(
            "admin.cache.$type"
        );

        $redirect = $baseRoute .
            ($current ? '/' . trim($current, '/') : '');

        return $this->redirectUrl(
            $redirect
        );
    }

    /**
     * ----------------------------------------
     * CLEAR ALL
     * ----------------------------------------
     */
    public function clearAll(
        array $params,
        Request $request
    ): Response {

        $this->cache->clearAll();

        $this->toast->add(
            'All cache cleared',
            'success'
        );

        return $this->redirectRoute(
            'admin.cache'
        );
    }
}