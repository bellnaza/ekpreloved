<?php

/*
 * EK Preloved front door for cPanel. deploy/cpanel-deploy.sh copies this into the
 * subdomain folder and replaces __APP__ with the app's real folder (outside public_html).
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appPath = '__APP__';

if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
