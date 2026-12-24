<?php

namespace Core;

class Controller
{
    protected function render(string $view, array $params = []): void
    {
        extract($params);

        $viewPath = dirname(__DIR__, 2) . '/views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            throw new \Exception("View not found: $viewPath");
        }

        require $viewPath;
    }
}