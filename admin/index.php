<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require '/home/ospacinc/laravel_admin/vendor/autoload.php';

$app = require_once '/home/ospacinc/laravel_admin/bootstrap/app.php';

$app->handleRequest(
    Request::capture()
);