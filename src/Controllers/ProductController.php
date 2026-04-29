<?php
/**
 * Product Controller
 */

class ProductController
{
    public function index(): void
    {
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $search     = trim($_GET['q'] ?? '');

        $products   = ProductModel::getAll($page, $categoryId, $search);
        $total      = ProductModel::countAll($categoryId, $search);
        $totalPages = (int)ceil($total / ITEMS_PER_PAGE);
        $categories = CategoryModel::getAll();
        $cartCount  = AuthMiddleware::isLoggedIn() ? CartModel::count($_SESSION['user_id']) : 0;

        include __DIR__ . '/../Views/products/index.php';
    }

    public function detail(string $slug): void
    {
        $product = ProductModel::getBySlug($slug);
        if (!$product) { http_response_code(404); include __DIR__ . '/../Views/errors/404.php'; return; }

        $categories = CategoryModel::getAll();
        $cartCount  = AuthMiddleware::isLoggedIn() ? CartModel::count($_SESSION['user_id']) : 0;
        include __DIR__ . '/../Views/products/detail.php';
    }
}
