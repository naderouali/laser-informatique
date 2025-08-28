<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Router;

// Route the request
$router = new Router();
$router->dispatch();


