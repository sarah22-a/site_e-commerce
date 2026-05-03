<?php

class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirectToRoute(string $route): void
    {
        redirect($route);
    }

    protected function csrfToken(): string
    {
        return Auth::csrfToken();
    }

    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';
            exit;
        }
    }

    protected function requireCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        Auth::verifyCsrf($token);
    }
}

