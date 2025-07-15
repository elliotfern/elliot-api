<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/' => [[['_route' => 'home', '_controller' => 'Interface\\Http\\Controller\\HomeController'], null, null, null, false, false, null]],
        '/api/users' => [[['_route' => 'list_users', '_controller' => 'Interface\\Http\\Controller\\ListUsersController'], null, ['GET' => 0], null, false, false, null]],
        '/api/login' => [[['_route' => 'api_login', '_controller' => 'Interface\\Http\\Controller\\LoginController::login'], null, ['POST' => 0], null, false, false, null]],
        '/test' => [
            [['_route' => 'test', '_controller' => 'Interface\\Http\\Controller\\TestController'], null, null, null, false, false, null],
            [['_route' => 'app_test', '_controller' => 'App\\Controller\\TestController::index'], null, null, null, false, false, null],
        ],
        '/api/doc' => [[['_route' => 'nelmio_api_doc', '_controller' => 'nelmio_api_doc.controller.swagger_ui'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
    ],
    [ // $dynamicRoutes
    ],
    null, // $checkCondition
];
