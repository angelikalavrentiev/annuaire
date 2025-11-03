<?php

use App\Core\Router; 

require_once '../vendor/autoload.php';
require_once '../config/Database.php';
require_once '../config/Routes.php';

$router = new Router($routes);
$router->start();