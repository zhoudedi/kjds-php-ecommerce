<?php
/**
 * Cart Controller
 */

class CartController
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();
        $items     = CartModel::getItems($_SESSION['user_id']);
        $subtotal  = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $cartCount = CartModel::count($_SESSION['user_id']);
        $categories = CategoryModel::getAll();
        include __DIR__ . '/../Views/cart/index.php';
    }

    public function add(): void
    {
        AuthMiddleware::requireLogin();
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = max(1, (int)($_POST['quantity'] ?? 1));

        $product = ProductModel::getById($productId);
        if (!$product || $product['stock'] < $qty) {
            $_SESSION['flash_error'] = '商品库存不足';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit;
        }

        CartModel::addOrUpdate($_SESSION['user_id'], $productId, $qty);
        $_SESSION['flash_success'] = '已加入购物车';
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/')); exit;
    }

    public function update(): void
    {
        AuthMiddleware::requireLogin();
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = (int)($_POST['quantity']   ?? 0);
        CartModel::updateQty($_SESSION['user_id'], $productId, $qty);
        header('Location: /cart'); exit;
    }

    public function remove(): void
    {
        AuthMiddleware::requireLogin();
        $productId = (int)($_POST['product_id'] ?? 0);
        CartModel::remove($_SESSION['user_id'], $productId);
        header('Location: /cart'); exit;
    }
}
