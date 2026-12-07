<?php
namespace App\Core;

class App {
    protected $controller = 'App\\Controllers\\HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Check if controller exists
        if(isset($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            $controllerFile = '../app/controllers/' . $controllerName . '.php';
            
            if(file_exists($controllerFile)) {
                $this->controller = 'App\\Controllers\\' . $controllerName;
                unset($url[0]);
            }
        }

        // Get the controller file path
        $controllerName = basename(str_replace('\\', '/', $this->controller));
        $controllerFile = '../app/controllers/' . $controllerName . '.php';
        
        // Load the controller file
        if(file_exists($controllerFile)) {
            require_once $controllerFile;
        } else {
            // Handle controller not found
            die('Controller not found: ' . $controllerName);
        }

        // Instantiate controller
        if(class_exists($this->controller)) {
            $this->controller = new $this->controller();
        } else {
            // Handle class not found
            die('Class not found: ' . $this->controller);
        }

        // Check if method exists
        if(isset($url[1])) {
            if(method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    protected function parseUrl() {
        if(isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}