<?php

class CartController extends Controller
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
        $cartProducts = $this->getCartProducts($cart);
        $totals = $this->cartTotals($cartProducts);

        $this->render('cart', [
            'items' => $cartProducts,
            'totals' => $totals,
        ]);
    }

    public function add(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        if ($productId <= 0) {
            $this->redirectToRoute('catalog');
        }
        if ($quantity <= 0) {
            $quantity = 1;
        }
        if ($quantity > 99) {
            $quantity = 99;
        }

        $product = Product::findById($productId);
        if (!$product) {
            $this->redirectToRoute('catalog');
        }

        $cart = &$this->cart();
        if (!isset($cart[$productId])) {
            $cart[$productId] = 0;
        }
        $cart[$productId] += $quantity;
        if ($cart[$productId] > 99) {
            $cart[$productId] = 99;
        }

        $this->redirectToRoute('cart');
    }

    public function update(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        if ($productId <= 0) {
            $this->redirectToRoute('cart');
        }

        $cart = &$this->cart();
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            if ($quantity > 99) {
                $quantity = 99;
            }
            $cart[$productId] = $quantity;
        }

        $this->redirectToRoute('cart');
    }

    public function remove(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            $cart = &$this->cart();
            unset($cart[$productId]);
        }
        $this->redirectToRoute('cart');
    }
}

