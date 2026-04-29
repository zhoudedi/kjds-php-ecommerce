<?php
/**
 * Category Model
 */

class CategoryModel
{
    public static function getAll(): array
    {
        return DB::fetchAll("SELECT * FROM categories ORDER BY name ASC");
    }

    public static function getBySlug(string $slug): array|false
    {
        return DB::fetchOne("SELECT * FROM categories WHERE slug = ?", [$slug]);
    }
}
