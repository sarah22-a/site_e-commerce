<?php

class Review
{
    public static function listByProduct(int $productId): array
    {
        return DB::fetchAll(
            "SELECT r.id, r.rating, r.comment, r.created_at,
                    u.name AS user_name
             FROM reviews r
             INNER JOIN users u ON u.id = r.user_id
             WHERE r.product_id = :pid
             ORDER BY r.created_at DESC
             LIMIT 50",
            ['pid' => $productId]
        );
    }

    public static function add(int $productId, int $userId, int $rating, string $comment): void
    {
        DB::query(
            "INSERT INTO reviews (product_id, user_id, rating, comment)
             VALUES (:product_id, :user_id, :rating, :comment)",
            [
                'product_id' => $productId,
                'user_id' => $userId,
                'rating' => $rating,
                'comment' => $comment,
            ]
        );
    }
}

