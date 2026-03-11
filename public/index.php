<?php

/*
|--------------------------------------------------------------------------
| Public Entry Point
|--------------------------------------------------------------------------
|
| All HTTP requests are directed here by the web server.
| This file loads the Composer autoloader and boots the Laravel app.
|
*/

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Register the Composer autoloader
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the incoming request
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
