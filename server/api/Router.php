<?php
/**
 * API Router
 * Handle routing untuk RESTful API endpoints
 */
class Router
{
    private $routes = [];
    private $basePath = '';

    public function __construct($basePath = '')
    {
        $this->basePath = $basePath;
    }

    /**
     * Add GET route
     */
    public function get($pattern, $callback)
    {
        $this->addRoute('GET', $pattern, $callback);
    }

    /**
     * Add POST route
     */
    public function post($pattern, $callback)
    {
        $this->addRoute('POST', $pattern, $callback);
    }

    /**
     * Add PUT route
     */
    public function put($pattern, $callback)
    {
        $this->addRoute('PUT', $pattern, $callback);
    }

    /**
     * Add DELETE route
     */
    public function delete($pattern, $callback)
    {
        $this->addRoute('DELETE', $pattern, $callback);
    }

    /**
     * Add route to routes array
     */
    private function addRoute($method, $pattern, $callback)
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $this->basePath . $pattern,
            'callback' => $callback
        ];
    }

    /**
     * Dispatch request to appropriate route
     */
    public function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Remove /kind-well/server prefix if exists
        $requestUri = str_replace('/kind-well/server', '', $requestUri);

        // Remove base path from request URI
        if ($this->basePath && strpos($requestUri, $this->basePath) === 0) {
            $requestUri = substr($requestUri, strlen($this->basePath));
        }

        error_log("Router Dispatch: Method=" . $requestMethod . " URI=" . $requestUri);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $params = $this->matchRoute($route['pattern'], $requestUri);

            if ($params !== false) {
                call_user_func_array($route['callback'], $params);
                return;
            }
        }

        // No route matched
        Response::notFound('Endpoint not found. Debug: Method=' . $requestMethod . ' URI=' . $requestUri);
    }

    /**
     * Match route pattern with request URI
     */
    private function matchRoute($pattern, $uri)
    {
        // Convert pattern to regex
        // Example: /api/users/{id} -> /api/users/([^/]+)
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            // Remove full match, keep only captured groups
            array_shift($matches);
            return $matches;
        }

        return false;
    }

    /**
     * Get request body as JSON
     */
    public static function getJsonInput()
    {
        $input = file_get_contents('php://input');
        return json_decode($input, true);
    }

    /**
     * Get query parameters
     */
    public static function getQueryParams()
    {
        return $_GET;
    }
}
