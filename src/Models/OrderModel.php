<?php
/**
 * Order Model
 */

class OrderModel
{
    public static function create(int $userId, float $total, string $address, string $note = ''): int
    {
        DB::query(
            "INSERT INTO orders (user_id, total_amount, address, note) VALUES (?, ?, ?, ?)",
            [$userId, $total, $address, $note]
        );
        return (int)DB::lastInsertId();
    }

    public static function addItem(int $orderId, int $productId, int $qty, float $price): void
    {
        DB::query(
            "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)",
            [$orderId, $productId, $qty, $price]
        );
    }

    public static function getByUser(int $userId): array
    {
        return DB::fetchAll(
            "SELECT o.*, COUNT(oi.id) AS item_count
             FROM orders o
             LEFT JOIN order_items oi ON o.id = oi.order_id
             WHERE o.user_id = ?
             GROUP BY o.id
             ORDER BY o.created_at DESC",
            [$userId]
        );
    }

    public static function getById(int $orderId, int $userId = 0): array|false
    {
        $sql    = "SELECT * FROM orders WHERE id = ?";
        $params = [$orderId];
        if ($userId) { $sql .= " AND user_id = ?"; $params[] = $userId; }
        return DB::fetchOne($sql, $params);
    }

    public static function getItems(int $orderId): array
    {
        return DB::fetchAll(
            "SELECT oi.*, p.name, p.image, p.slug FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = ?",
            [$orderId]
        );
    }

    public static function updateStatus(int $orderId, string $status): void
    {
        DB::query("UPDATE orders SET status = ? WHERE id = ?", [$status, $orderId]);
    }
}
