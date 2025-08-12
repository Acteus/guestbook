<?php
$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$routes =
    [
        '/' => 'controllers/home.php',
        '/write' => 'controllers/write.php',
        '/view' => 'controllers/view.php',
    ];


function routeToCountroller($uri, $routes)
{
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        echo "404 Not Found";
    }
};


routeToCountroller($uri, $routes);
