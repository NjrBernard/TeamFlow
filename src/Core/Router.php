<?php

namespace Core;

final class Router
{
    private array $getRoutes = [];
    private array $postRoutes = [];
    // private array $getRegExRoutes = [];


    public function get(string $path, callable $handler): void
    {
        $this->getRoutes[$path] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->postRoutes[$path] = $handler;
    }

    public function dispatch(Request $request, Response $response): void
    {
        $path = $request->path();
        $method = $request->method();

        // Select the appropriate routes array based on method
        $routes = ($method === 'GET') ? $this->getRoutes : $this->postRoutes;

        // First, try exact match
        if (isset($routes[$path])) {
            $routes[$path]($request, $response);
            return;
        }

        // Then, try pattern matching for routes with parameters
        foreach ($routes as $pattern => $handler) {

            if (strpos($pattern, '{') !== false) {

                // Remplace {id} par un groupe capturant
                $regexPattern = preg_replace('#\{[^}]+\}#', '(\d+)', $pattern);

                // Ajoute les délimiteurs et les ancres
                $regexPattern = '#^' . $regexPattern . '$#';

                if (preg_match($regexPattern, $path, $matches)) {

                    $id = isset($matches[1]) ? (int) $matches[1] : null;

                    $handler($id, $request, $response);
                    return;
                }
            }
        }

        if ($path === '/confidentialite') {
            include 'confidentialite.html';
            exit;
        }

        // No route found
        $response->render('not-found', [], 404);
    }
}
