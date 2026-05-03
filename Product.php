<?php

class Product
{
    public static function findById(int $id): ?array
    {
        $sql = "
            SELECT
                p.*,
                (SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id) AS avg_rating,
                (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS reviews_count
            FROM products p
            WHERE p.id = :id
            LIMIT 1
        ";
        $row = DB::fetch($sql, ['id' => $id]);
        if (!$row) {
            return null;
        }

        $row['avg_rating'] = $row['avg_rating'] !== null ? (float)$row['avg_rating'] : null;
        $row['reviews_count'] = (int)$row['reviews_count'];
        $row['price'] = (float)$row['price'];
        $row['popularity_score'] = (int)$row['popularity_score'];

        return $row;
    }

    public static function featuredByType(string $type, int $limit = 4): array
    {
        return DB::fetchAll(
            "SELECT id, name, type, price, popularity_score, is_new, is_featured, image_url, description
             FROM products
             WHERE type = :type AND is_featured = 1
             ORDER BY popularity_score DESC
             LIMIT " . (int)$limit,
            ['type' => $type]
        );
    }

    public static function newArrivals(int $limit = 6): array
    {
        return DB::fetchAll(
            "SELECT id, name, type, price, popularity_score, is_new, is_featured, image_url, description
             FROM products
             WHERE is_new = 1
             ORDER BY created_at DESC
             LIMIT " . (int)$limit,
            []
        );
    }

    public static function topPopular(int $limit = 6): array
    {
        return DB::fetchAll(
            "SELECT id, name, type, price, popularity_score, is_new, is_featured, image_url, description
             FROM products
             ORDER BY popularity_score DESC
             LIMIT " . (int)$limit,
            []
        );
    }

    public static function search(array $filters, int $limit = 24, int $offset = 0): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['type'])) {
            $where[] = 'p.type = :type';
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['only_new'])) {
            $where[] = 'p.is_new = 1';
        }

        if (isset($filters['min_popularity']) && $filters['min_popularity'] !== '') {
            $where[] = 'p.popularity_score >= :min_popularity';
            $params['min_popularity'] = (int)$filters['min_popularity'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $where[] = 'p.price >= :min_price';
            $params['min_price'] = (float)$filters['min_price'];
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $where[] = 'p.price <= :max_price';
            $params['max_price'] = (float)$filters['max_price'];
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sort = $filters['sort'] ?? 'popularite';
        switch ($sort) {
            case 'prix_asc':
                $orderBy = 'p.price ASC';
                break;
            case 'prix_desc':
                $orderBy = 'p.price DESC';
                break;
            case 'nouveautes':
                $orderBy = 'p.is_new DESC, p.created_at DESC';
                break;
            case 'popularite':
            default:
                $orderBy = 'p.popularity_score DESC';
                break;
        }

        $sql = "
            SELECT
                p.id, p.name, p.type, p.price, p.popularity_score, p.is_new, p.is_featured, p.image_url, p.description,
                (SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
            FROM products p
            {$whereSql}
            ORDER BY {$orderBy}
            LIMIT " . (int)$limit . " OFFSET " . (int)$offset . "
        ";

        return DB::fetchAll($sql, $params);
    }

    public static function listByIds(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT id, name, type, price, image_url, description FROM products WHERE id IN ({$placeholders})";
        $stmt = DB::pdo()->prepare($sql);
        $stmt->execute(array_values($ids));
        return $stmt->fetchAll();
    }
}

