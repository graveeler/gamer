<?php

use NTTech\Router\Router;

require "vendor/autoload.php";

$route = new Router(BASE_PATH);

$route->namespace("Source\Controllers\Site");
$route->group(null);

$route->get("/", "Web:home", "web.home");
$route->get("/contact", "Web:contact", "web.contact");
$route->get("/debug", "Web:debug", "web.debug");

$route->dispatch();

if ($route->error()) {
    echo $route->error();
}
