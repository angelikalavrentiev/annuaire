<?php

namespace App\Core;

class Router{

    private $routes;

    public function __construct(array $routes) {
        $this->routes = $routes;
    }

    public function start() :void{
 
        $route = $_GET['route'] ?? 'learners';
        
        if (isset ($this->routes[$route])) {
            $controllerName = "App\Controllers\\" .$this->routes[$route]['controller'];
            $actionName = $this->routes[$route]['action'];

            $controller = new $controllerName();
            $controller->$actionName();
        } else {
            http_response_code(404);
            echo "Page not found";
        }
    }
}