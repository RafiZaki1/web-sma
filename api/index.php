<?php

/*
 * Vercel entry point. Every request that is not a static asset is rewritten here
 * (see vercel.json). This mirrors public/index.php, which is excluded from the Vercel
 * upload (.vercelignore) so the static file server can never hand out PHP source.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

// Vercel reports /api/index.php as the script, so Laravel would treat /api as the install
// folder and strip it from /api/* URLs ("The route fact-checks could not be found").
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
