<?php

class CheckoutController extends Controller
{
    private function &cart(): array
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    private function getCartProducts(array $cart): array
    {
        $ids = array_keys($cart);
        $products = Product::listByIds(array_map('intval', $ids));
        $byId = [];
        foreach ($products as $p) {
            $byId[(int)$p['id']] = $p;
        }

        $result = [];
        foreach ($cart as $pid => $qty) {
            $pid = (int)$pid;
            $qty = (int)$qty;
            if ($qty <= 0 || !isset($byId[$pid])) {
                continue;
            }
            $item = $byId[$pid];
            $item['quantity'] = $qty;
            $item['line_total'] = ((float)$item['price']) * $qty;
            $result[] = $item;
        }
        return $result;
    }

    private function cartTotals(array $products): array
    {
        $subtotal = 0.0;
        $count = 0;
        foreach ($products as $p) {
            $subtotal += (float)$p['line_total'];
            $count += (int)$p['quantity'];
        }
        // Simple luxury “shipping” simulation: free shipping over 200.
        $shipping = $subtotal >= 200 ? 0.0 : 12.0;
        $total = $subtotal + $shipping;
        return [
            'count' => $count,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }

    public function index(): void
    {
        $cart = $this->cart();
        if (!$cart) {
            $this->redirectToRoute('cart');
        }

        $cartProducts = $this->getCartProducts($cart);
        if (!$cartProducts) {
            $this->redirectToRoute('cart');
        }

        $totals = $this->cartTotals($cartProducts);
        $user = Auth::user();

        $this->render('checkout/index', [
            'items' => $cartProducts,
            'totals' => $totals,
            'user' => $user,
            'error' => null,
        ]);
    }

    public function pay(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $cart = $this->cart();
        if (!$cart) {
            $this->redirectToRoute('cart');
        }

        $customerName = trim((string)($_POST['customer_name'] ?? ''));
        $customerEmail = trim((string)($_POST['customer_email'] ?? ''));
        $shippingAddress = trim((string)($_POST['shipping_address'] ?? ''));
        $shippingCity = trim((string)($_POST['shipping_city'] ?? ''));
        $shippingPostalCode = trim((string)($_POST['shipping_postal_code'] ?? ''));

        if ($customerName === '' || mb_strlen($customerName) < 2) {
            $this->render('checkout/index', [
                'items' => $this->getCartProducts($cart),
                'totals' => $this->cartTotals($this->getCartProducts($cart)),
                'user' => Auth::user(),
                'error' => 'Nom invalide.',
            ]);
            return;
        }
        if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
            $this->render('checkout/index', [
                'items' => $this->getCartProducts($cart),
                'totals' => $this->cartTotals($this->getCartProducts($cart)),
                'user' => Auth::user(),
                'error' => 'Email invalide.',
            ]);
            return;
        }
        if ($shippingAddress === '' || $shippingCity === '' || $shippingPostalCode === '') {
            $this->render('checkout/index', [
                'items' => $this->getCartProducts($cart),
                'totals' => $this->cartTotals($this->getCartProducts($cart)),
                'user' => Auth::user(),
                'error' => 'Adresse de livraison incomplète.',
            ]);
            return;
        }

        $checkout = [
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'shipping_address' => $shippingAddress,
            'shipping_city' => $shippingCity,
            'shipping_postal_code' => $shippingPostalCode,
        ];

        $orderId = Order::createFromCart((int)Auth::userId(), $cart, $checkout, 'SIMULATION');

        // Clear cart after successful “payment”.
        $_SESSION['cart'] = [];

        header('Location: index.php?r=checkout_success&order_id=' . $orderId);
        exit;
    }

    public function success(): void
    {
        $orderId = (int)($_GET['order_id'] ?? 0);
        if ($orderId <= 0) {
            http_response_code(404);
            echo 'Commande introuvable.';
            return;
        }

        $order = Order::findByIdForUser($orderId, (int)Auth::userId());
        if (!$order) {
            http_response_code(404);
            echo 'Commande introuvable.';
            return;
        }

        $this->render('checkout/success', [
            'order' => $order,
        ]);
    }
}

