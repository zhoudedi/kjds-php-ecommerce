<?php
/**
 * Product Model
 */

class ProductModel
{
    public static function getAll(int $page = 1, ?int $categoryId = null, string $search = ''): array
    {
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        $where  = ['p.status = ?'];
        $params = ['active'];

        if ($categoryId) {
            $where[]  = 'p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($search) {
            $where[]  = '(p.name LIKE ? OR p.description LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE $whereClause
                ORDER BY p.created_at DESC
                LIMIT ? OFFSET ?";
        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        return DB::fetchAll($sql, $params);
    }

    public static function countAll(?int $categoryId = null, string $search = ''): int
    {
        $where  = ['status = ?'];
        $params = ['active'];
        if ($categoryId) { $where[] = 'category_id = ?'; $params[] = $categoryId; }
        if ($search)     { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }

        $whereClause = implode(' AND ', $where);
        $row = DB::fetchOne("SELECT COUNT(*) AS cnt FROM products WHERE $whereClause", $params);
        return (int)($row['cnt'] ?? 0);
    }

    public static function getBySlug(string $slug): array|false
    {
        return DB::fetchOne(
            "SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.slug = ? AND p.status = 'active'",
            [$slug]
        );
    }

    public static function getById(int $id): array|false
    {
        return DB::fetchOne("SELECT * FROM products WHERE id = ?", [$id]);
    }

    public static function updateStock(int $id, int $delta): void
    {
        DB::query("UPDATE products SET stock = stock + ? WHERE id = ?", [$delta, $id]);
    }
}
