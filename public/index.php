<?php

use App\Kernel;
use Symfony\Component\ErrorHandler\Debug;
use Symfony\Component\HttpFoundation\Request;

require '/home/epgylzqu/symfony_elliot_cat_backend/vendor/autoload.php';
require '/home/epgylzqu/symfony_elliot_cat_backend/config/bootstrap.php';

$env = $_SERVER['APP_ENV'] ?? 'prod';
$debug = (bool) ($_SERVER['APP_DEBUG'] ?? false);

if ($debug) {
    umask(0000);
    Debug::enable();
}

//$kernel = new Kernel($env, $debug);
$kernel = new Kernel($env, true);
$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
