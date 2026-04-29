<?php
/**
 * Cart Model
 */

class CartModel
{
    public static function getItems(int $userId): array
    {
        return DB::fetchAll(
            "SELECT c.id, c.quantity, p.id AS product_id, p.name, p.price, p.image, p.stock, p.slug
             FROM cart c
             JOIN products p ON c.product_id = p.id
             WHERE c.user_id = ?",
            [$userId]
        );
    }

    public static function addOrUpdate(int $userId, int $productId, int $qty = 1): void
    {
        DB::query(
            "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE quantity = quantity + ?",
            [$userId, $productId, $qty, $qty]
        );
    }

    public static function updateQty(int $userId, int $productId, int $qty): void
    {
        if ($qty <= 0) {
            self::remove($userId, $productId);
        } else {
            DB::query("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?",
                [$qty, $userId, $productId]);
        }
    }

    public static function remove(int $userId, int $productId): void
    {
        DB::query("DELETE FROM cart WHERE user_id = ? AND product_id = ?", [$userId, $productId]);
    }

    public static function clear(int $userId): void
    {
        DB::query("DELETE FROM cart WHERE user_id = ?", [$userId]);
    }

    public static function count(int $userId): int
    {
        $row = DB::fetchOne("SELECT SUM(quantity) AS cnt FROM cart WHERE user_id = ?", [$userId]);
        return (int)($row['cnt'] ?? 0);
    }
}
