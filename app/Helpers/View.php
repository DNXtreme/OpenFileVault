<?php

declare(strict_types=1);

namespace App\Helpers;

class View
{
    public static function render(string $template, array $data = [], string $layout = 'app'): void
    {
        $layoutPath = TEMPLATE_PATH . '/layouts/' . $layout . '.php';
        $contentPath = TEMPLATE_PATH . '/' . $template . '.php';

        if (!file_exists($contentPath)) {
            http_response_code(500);
            echo 'Template not found: ' . Security::sanitize($template);
            return;
        }

        if (!file_exists($layoutPath)) {
            http_response_code(500);
            echo 'Layout not found: ' . Security::sanitize($layout);
            return;
        }

        foreach ($data as $__key => $__value) {
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $__key)) {
                continue;
            }
            ${$__key} = $__value;
        }

        ob_start();
        require $contentPath;
        $__content = ob_get_clean();

        require $layoutPath;
    }

    public static function partial(string $template, array $data = []): void
    {
        $path = TEMPLATE_PATH . '/' . $template . '.php';
        if (!file_exists($path)) {
            return;
        }

        foreach ($data as $__key => $__value) {
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $__key)) {
                continue;
            }
            ${$__key} = $__value;
        }

        require $path;
    }

    public static function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $url, int $statusCode = 302): void
    {
        $parsed = parse_url($url);
        if (isset($parsed['host']) || isset($parsed['scheme'])) {
            $url = '/';
        }
        header('Location: ' . $url, true, $statusCode);
        exit;
    }
}
