<?php
/**
 * Application Router
 * Maps incoming HTTP requests to corresponding Controllers and actions.
 */

class Router {
    private array $routes = [];

    public function get(string $path, array $handler): void {
        $this->routes['GET'][$this->normalizePath($path)] = $handler;
    }

    public function post(string $path, array $handler): void {
        $this->routes['POST'][$this->normalizePath($path)] = $handler;
    }

    private function normalizePath(string $path): string {
        $trimmed = trim($path, '/');
        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Support path from either mod_rewrite or query parameter 'url' / 'route'
        if (isset($_GET['route'])) {
            $path = '/' . trim($_GET['route'], '/');
        } elseif (isset($_GET['url'])) {
            $path = '/' . trim($_GET['url'], '/');
        } else {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            // Strip query string
            if (($pos = strpos($uri, '?')) !== false) {
                $uri = substr($uri, 0, $pos);
            }
            // Strip base directory if running in a subdirectory
            $baseDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            if ($baseDir !== '/' && strpos($uri, $baseDir) === 0) {
                $uri = substr($uri, strlen($baseDir));
            }
            $path = '/' . trim($uri, '/');
        }

        $path = $this->normalizePath($path);

        if (isset($this->routes[$method][$path])) {
            [$controllerName, $action] = $this->routes[$method][$path];

            require_once APP_ROOT . "/controllers/{$controllerName}.php";
            $controller = new $controllerName();

            if (method_exists($controller, $action)) {
                $controller->$action();
                return;
            }
        }

        // Route not found -> 404
        http_response_code(404);
        $pageTitle = "404 Page Not Found";
        $errorView = APP_ROOT . '/views/errors/404.php';
        if (file_exists($errorView)) {
            require APP_ROOT . '/views/layouts/header.php';
            require $errorView;
            require APP_ROOT . '/views/layouts/footer.php';
        } else {
            echo "<div style='font-family:sans-serif; text-align:center; padding:50px;'><h2>404 Not Found</h2><p>The requested page does not exist.</p><a href='" . BASE_URL . "/'>Return Home</a></div>";
        }
    }
}
