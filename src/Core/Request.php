<?php

namespace Core;

final class Request {

    public function path(): string {
        $path = $_SERVER['REQUEST_URI'];
        // Remove query string from path
        $path = parse_url($path, PHP_URL_PATH);
        return is_string($path) && $path !== '' ? $path : '/';
    }

    public function method(): string {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function isPost(): bool {
        return $this->method() === 'POST';
    }

    public function isGet(): bool {
    return $this->method() === 'GET';
}


    public function post(string $key): mixed {
        return $_POST[$key] ?? null;
    }

    public function get(string $key, mixed $default = null): mixed {
        return $_GET[$key] ?? $default;
    }

    public function query(string $key, mixed $default = null): mixed {
        return $this->get($key, $default);
    }

    public function all(): array {
        return $this->isPost() ? $_POST : $_GET;
    }
}