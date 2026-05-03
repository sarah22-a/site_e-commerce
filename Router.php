<?php

class Router
{
    public function dispatch(string $route, string $method): void
    {
        $route = trim($route);
        $method = strtoupper($method);

        try {
            switch ($route) {
                case '':
                case 'home':
                    $this->requireMethod($method, ['GET']);
                    (new HomeController())->index();
                    return;

                case 'catalog':
                    $this->requireMethod($method, ['GET']);
                    (new CatalogController())->index();
                    return;

                case 'products':
                    $this->requireMethod($method, ['GET']);
                    (new ProductsController())->index();
                    return;

                case 'product':
                    $this->requireMethod($method, ['GET']);
                    (new ProductController())->show();
                    return;

                case 'review_add':
                    $this->requireMethod($method, ['POST']);
                    Auth::requireLogin();
                    (new ProductController())->addReview();
                    return;

                case 'cart':
                    $this->requireMethod($method, ['GET']);
                    (new CartController())->index();
                    return;

                case 'cart_add':
                    $this->requireMethod($method, ['POST']);
                    (new CartController())->add();
                    return;

                case 'cart_update':
                    $this->requireMethod($method, ['POST']);
                    (new CartController())->update();
                    return;

                case 'cart_remove':
                    $this->requireMethod($method, ['POST']);
                    (new CartController())->remove();
                    return;

                case 'login':
                    if ($method === 'GET') {
                        (new AuthController())->loginForm();
                        return;
                    }
                    $this->requireMethod($method, ['POST']);
                    (new AuthController())->login();
                    return;

                case 'register':
                    if ($method === 'GET') {
                        (new AuthController())->registerForm();
                        return;
                    }
                    $this->requireMethod($method, ['POST']);
                    (new AuthController())->register();
                    return;

                case 'logout':
                    if ($method === 'GET') {
                        (new AuthController())->logoutPage();
                        return;
                    }
                    $this->requireMethod($method, ['POST']);
                    (new AuthController())->logout();
                    return;

                case 'contact':
                    if ($method === 'GET') {
                        (new ContactController())->index();
                        return;
                    }
                    $this->requireMethod($method, ['POST']);
                    (new ContactController())->send();
                    return;

                case 'checkout':
                    if ($method === 'GET') {
                        Auth::requireLogin();
                        (new CheckoutController())->index();
                        return;
                    }
                    Auth::requireLogin();
                    $this->requireMethod($method, ['POST']);
                    (new CheckoutController())->pay();
                    return;

                case 'checkout_success':
                    $this->requireMethod($method, ['GET']);
                    Auth::requireLogin();
                    (new CheckoutController())->success();
                    return;

                default:
                    http_response_code(404);
                    echo 'Page not found.';
                    return;
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo 'Erreur: ' . e($e->getMessage());
        }
    }

    private function requireMethod(string $method, array $allowed): void
    {
        if (!in_array($method, $allowed, true)) {
            http_response_code(405);
            echo 'Method Not Allowed';
            exit;
        }
    }
}

