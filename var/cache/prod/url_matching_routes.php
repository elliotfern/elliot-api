<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/api/doc' => [[['_route' => 'nelmio_api_doc', '_controller' => 'nelmio_api_doc.controller.swagger_ui'], null, null, null, false, false, null]],
        '/api/auth/get' => [[['_route' => 'api_auth_get', '_controller' => 'Interface\\Http\\Controller\\AuthStatusController::getAuthStatus'], null, ['GET' => 0], null, false, false, null]],
        '/api/persona' => [[['_route' => 'create_persona', '_controller' => 'Interface\\Http\\Controller\\CreatePersonaController'], null, ['POST' => 0], null, false, false, null]],
        '/api/users' => [
            [['_route' => 'create_user', '_controller' => 'Interface\\Http\\Controller\\CreateUserController'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'list_users', '_controller' => 'Interface\\Http\\Controller\\ListUsersController'], null, ['GET' => 0], null, false, false, null],
        ],
        '/' => [[['_route' => 'home', '_controller' => 'Interface\\Http\\Controller\\HomeController'], null, null, null, false, false, null]],
        '/api/persones' => [[['_route' => 'list_persones', '_controller' => 'Interface\\Http\\Controller\\ListPersonesController'], null, ['GET' => 0], null, false, false, null]],
        '/api/login' => [[['_route' => 'api_login', '_controller' => 'Interface\\Http\\Controller\\LoginController::login'], null, ['POST' => 0], null, false, false, null]],
        '/api/paisos' => [
            [['_route' => 'interface_http_pais_index', '_controller' => 'Interface\\Http\\Controller\\PaisController::index'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'interface_http_pais_create', '_controller' => 'Interface\\Http\\Controller\\PaisController::create'], null, ['POST' => 0], null, false, false, null],
        ],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/api/(?'
                    .'|users/([^/]++)(?'
                        .'|(*:32)'
                    .')'
                    .'|p(?'
                        .'|ersona/([^/]++)(?'
                            .'|(*:62)'
                            .'|(*:69)'
                        .')'
                        .'|aisos/([^/]++)(?'
                            .'|(*:94)'
                        .')'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        32 => [
            [['_route' => 'delete_user', '_controller' => 'Interface\\Http\\Controller\\DeleteUserController'], ['id'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'get_user_by_id', '_controller' => 'Interface\\Http\\Controller\\GetUserController'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'update_user', '_controller' => 'Interface\\Http\\Controller\\UpdateUserController'], ['id'], ['PUT' => 0], null, false, true, null],
        ],
        62 => [[['_route' => 'get_persona_detail', '_controller' => 'Interface\\Http\\Controller\\GetPersonaDetailController'], ['slug'], ['GET' => 0], null, false, true, null]],
        69 => [[['_route' => 'update_persona', '_controller' => 'Interface\\Http\\Controller\\UpdatePersonaController'], ['id'], ['PUT' => 0, 'PATCH' => 1], null, false, true, null]],
        94 => [
            [['_route' => 'interface_http_pais_show', '_controller' => 'Interface\\Http\\Controller\\PaisController::show'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'interface_http_pais_update', '_controller' => 'Interface\\Http\\Controller\\PaisController::update'], ['id'], ['PUT' => 0, 'PATCH' => 1], null, false, true, null],
            [['_route' => 'interface_http_pais_delete', '_controller' => 'Interface\\Http\\Controller\\PaisController::delete'], ['id'], ['DELETE' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
