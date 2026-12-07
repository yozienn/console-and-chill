<?php
namespace App\Core;

class Router {
    private $routes = [];
    private $db;
    
    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
        
        // Load routes
        $this->routes = require_once __DIR__ . '/../routes.php';
    }
    
    /**
     * Route the request
     */
    public function route() {
        $uri = $_SERVER['REQUEST_URI'];
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }
        
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        
        // If empty URI, set to root
        if (empty($uri)) {
            $uri = '/';
        }
        
        // Check if route exists
        foreach ($this->routes as $route => $handler) {
            // Split route into method and path
            list($routeMethod, $routePath) = explode('|', $route, 2);
            
            // Check if method matches
            if ($routeMethod !== $method && $routeMethod !== 'ANY') {
                continue;
            }
            
            // Convert route to regex pattern
            $pattern = $this->routeToRegex($routePath);
            
            // Check if URI matches pattern
            if (preg_match($pattern, $uri, $matches)) {
                // Remove full match
                array_shift($matches);
                
                // Split handler into controller and method
                list($controller, $method) = explode('@', $handler);
                
                // Add namespace to controller
                $controller = "\\App\\Controllers\\{$controller}";
                
                // Create controller instance
                $controllerInstance = new $controller($this->db);
                
                // Call method with parameters
                call_user_func_array([$controllerInstance, $method], $matches);
                return;
            }
        }
        
        // Route not found
        header("HTTP/1.0 404 Not Found");
        require_once __DIR__ . '/../views/errors/404.php';
    }
    
    /**
     * Convert route to regex pattern
     * 
     * @param string $route Route path
     * @return string Regex pattern
     */
    private function routeToRegex($route) {
        // Escape forward slashes
        $route = preg_replace('/\//', '\\/', $route);
        
        // Convert variables e.g. {id} to regex pattern
        $route = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[^\/]+)', $route);
        
        // Convert variables with custom regex e.g. {id:[0-9]+} to regex pattern
        $route = preg_replace('/\{([a-z]+):([^\}]+)\}/', '(?P<\1>\2)', $route);
        
        // Add start and end delimiters
        $route = '/^' . $route . '$/i';
        
        return $route;
    }
}