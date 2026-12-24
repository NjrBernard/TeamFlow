<?php

namespace Core;

final class Response
{
    public function render(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        extract($data);

        // Check both possible view locations
        $viewPathPages = __DIR__ . '/../../views/pages/' . $view . '.php';
        $viewPathDirect = __DIR__ . '/../../views/' . $view . '.php';

        // Try legacy structure first (with /pages/)
        if (file_exists($viewPathPages)) {
            require __DIR__ . '/../../views/partials/header.php';
            if (isset($_COOKIE['user_connected']) && isset($_COOKIE['user_connected'])) {
                require __DIR__ . '/../../views/partials/sidebar.php';
            } else {
                require __DIR__ . '/../../views/partials/sidebar_not_connected.php';
            }
            echo '<div class="content">';
            require $viewPathPages;
            echo '</div>';
            require __DIR__ . '/../../views/partials/footer.php';
            return;
        }

        // Try new structure (direct path with header included in view)
        if (file_exists($viewPathDirect)) {
            require $viewPathDirect;
            require __DIR__ . '/../../views/partials/footer.php';
            return;
        }

        // View not found
        http_response_code(404);
        echo "View not found: $view<br>";
        echo "Tried: $viewPathPages<br>";
        echo "Tried: $viewPathDirect<br>";
    }

    public function redirect(string $to, int $status = 302): void
    {
        header('Location: ' . $to, true, $status);
        exit;
    }

    public function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function renderToString(string $view, array $data = []): string
    {
        extract($data);

        $viewPathPages = __DIR__ . '/../../views/pages/' . $view . '.php';
        $viewPathDirect = __DIR__ . '/../../views/' . $view . '.php';

        ob_start();

        if (file_exists($viewPathPages)) {
            require $viewPathPages;
            return ob_get_clean();
        }

        if (file_exists($viewPathDirect)) {
            require $viewPathDirect;
            return ob_get_clean();
        }

        ob_end_clean();
        throw new \RuntimeException("View not found: $view");
    }
}