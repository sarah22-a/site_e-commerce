<?php

class Order
{
    public static function createFromCart(
        int $userId,
        array $cart,
        array $checkout,
        string $paymentMethod = 'SIMULATION'
    ): int {
        // Fetch products in one query for stable pricing.
        $productIds = array_map('intval', array_keys($cart));
        $products = Product::listByIds($productIds);

        $productsById = [];
        foreach ($products as $p) {
            $productsById[(int)$p['id']] = $p;
        }

        $total = 0.0;
        foreach ($cart as $pid => $qty) {
            $pid = (int)$pid;
            $qty = (int)$qty;
            if (!isset($productsById[$pid]) || $qty <= 0) {
                continue;
            }
            $total += ((float)$productsById[$pid]['price']) * $qty;
        }

        if ($total <= 0) {
            throw new Exception('Panier vide ou invalide.');
        }

        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $paymentReference = 'SIM-' . bin2hex(random_bytes(6));

            DB::query(
                "INSERT INTO orders
                (user_id, total_amount, status, payment_method, payment_reference,
                 customer_name, customer_email, shipping_address, shipping_city, shipping_postal_code)
                 VALUES
                (:user_id, :total_amount, 'PAID', :payment_method, :payment_reference,
                 :customer_name, :customer_email, :shipping_address, :shipping_city, :shipping_postal_code)",
                [
                    'user_id' => $userId,
                    'total_amount' => $total,
                    'payment_method' => $paymentMethod,
                    'payment_reference' => $paymentReference,
                    'customer_name' => $checkout['customer_name'],
                    'customer_email' => $checkout['customer_email'],
                    'shipping_address' => $checkout['shipping_address'],
                    'shipping_city' => $checkout['shipping_city'],
                    'shipping_postal_code' => $checkout['shipping_postal_code'],
                ]
            );

            $orderId = (int)DB::lastInsertId();

            foreach ($cart as $pid => $qty) {
                $pid = (int)$pid;
                $qty = (int)$qty;
                if (!isset($productsById[$pid]) || $qty <= 0) {
                    continue;
                }

                $unitPrice = (float)$productsById[$pid]['price'];
                $lineTotal = $unitPrice * $qty;

                DB::query(
                    "INSERT INTO order_items (order_id, product_id, unit_price, quantity, line_total)
                     VALUES (:order_id, :product_id, :unit_price, :quantity, :line_total)",
                    [
                        'order_id' => $orderId,
                        'product_id' => $pid,
                        'unit_price' => $unitPrice,
                        'quantity' => $qty,
                        'line_total' => $lineTotal,
                    ]
                );
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function listByUser(int $userId): array
    {
        return DB::fetchAll(
            "SELECT id, total_amount, status, payment_method, payment_reference, created_at
             FROM orders
             WHERE user_id = :uid
             ORDER BY created_at DESC
             LIMIT 50",
            ['uid' => $userId]
        );
    }

    public static function findByIdForUser(int $orderId, int $userId): ?array
    {
        $order = DB::fetch(
            "SELECT *
             FROM orders
             WHERE id = :oid AND user_id = :uid
             LIMIT 1",
            ['oid' => $orderId, 'uid' => $userId]
        );
        if (!$order) {
            return null;
        }

        $items = DB::fetchAll(
            "SELECT oi.quantity, oi.unit_price, oi.line_total,
                    p.name, p.image_url, p.type
             FROM order_items oi
             INNER JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :oid",
            ['oid' => $orderId]
        );

        $order['items'] = $items;
        return $order;
    }
}

