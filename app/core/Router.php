<?php
// Simple URL Routing System

class Router {
    private $routes = [];
    
    // Add GET route
    public function get($uri, $controller, $method) {
        $this->routes['GET'][$uri] = ['controller' => $controller, 'method' => $method];
    }
    
    // Add POST route
    public function post($uri, $controller, $method) {
        $this->routes['POST'][$uri] = ['controller' => $controller, 'method' => $method];
    }
    
    // Dispatch route
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if exists
        $basePath = '';
        if (strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }
        
        // Default to home if root
        if ($requestUri === '/' || $requestUri === '') {
            $requestUri = '/home';
        }
        
        // Check for matching route
        if (isset($this->routes[$requestMethod][$requestUri])) {
            $route = $this->routes[$requestMethod][$requestUri];
            $controllerName = $route['controller'];
            $methodName = $route['method'];
            
            // Load controller file
            $controllerFile = dirname(__DIR__) . "/controllers/{$controllerName}.php";
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                
                // Instantiate controller and call method
                $controller = new $controllerName();
                $controller->$methodName();
                return;
            }
        }
        
        // Check for dynamic routes (e.g., /profile/123)
        foreach ($this->routes[$requestMethod] ?? [] as $pattern => $route) {
            // Convert route pattern to regex
            $pattern = preg_replace('/\{[a-zA-Z]+\}/', '([^/]+)', $pattern);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remove full match
                
                $controllerName = $route['controller'];
                $methodName = $route['method'];
                
                // Load controller file
                $controllerFile = dirname(__DIR__) . "/controllers/{$controllerName}.php";
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    
                    // Instantiate controller and call method with parameters
                    $controller = new $controllerName();
                    call_user_func_array([$controller, $methodName], $matches);
                    return;
                }
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        echo "404 - Page Not Found";
    }
    
    // Redirect helper
    public static function redirect($path) {
        header("Location: {$path}");
        exit;
    }
}