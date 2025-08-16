<?php
session_start();
$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

// Remove the /guestbook prefix to match our routes
$uri = str_replace('/guestbook', '', $uri);
// Handle empty URI or just '/' 
if ($uri === '' || $uri === '/') {
    $uri = '/';
}

$routes =
    [
        '/' => 'controllers/home.php',
        '/write' => 'controllers/write.php',
        '/view' => 'controllers/view.php',
        '/signin' => 'controllers/signin.php',
        '/signup' => 'controllers/signup.php',
        '/signout' => 'controllers/signout.php',
        '/delete' => 'controllers/messages/delete.php',
        '/edit' => 'controllers/messages/edit.php'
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
