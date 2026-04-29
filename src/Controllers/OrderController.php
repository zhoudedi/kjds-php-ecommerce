<?php
/**
 * Order Controller
 */

class OrderController
{
    public function checkout(): void
    {
        AuthMiddleware::requireLogin();
        $items = CartModel::getItems($_SESSION['user_id']);
        if (empty($items)) { header('Location: /cart'); exit; }

        $subtotal   = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $cartCount  = CartModel::count($_SESSION['user_id']);
        $categories = CategoryModel::getAll();
        $error      = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_error']);
        include __DIR__ . '/../Views/orders/checkout.php';
    }

    public function place(): void
    {
        AuthMiddleware::requireLogin();
        $address = trim($_POST['address'] ?? '');
        $note    = trim($_POST['note']    ?? '');

        if (!$address) {
            $_SESSION['flash_error'] = '请填写收货地址';
            header('Location: /checkout'); exit;
        }

        $items = CartModel::getItems($_SESSION['user_id']);
        if (empty($items)) { header('Location: /cart'); exit; }

        // Validate stock
        foreach ($items as $item) {
            $product = ProductModel::getById($item['product_id']);
            if (!$product || $product['stock'] < $item['quantity']) {
                $_SESSION['flash_error'] = "商品「{$item['name']}」库存不足";
                header('Location: /checkout'); exit;
            }
        }

        $total   = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $orderId = OrderModel::create($_SESSION['user_id'], $total, $address, $note);

        foreach ($items as $item) {
            OrderModel::addItem($orderId, $item['product_id'], $item['quantity'], $item['price']);
            ProductModel::updateStock($item['product_id'], -$item['quantity']);
        }

        CartModel::clear($_SESSION['user_id']);
        header("Location: /orders/$orderId"); exit;
    }

    public function list(): void
    {
        AuthMiddleware::requireLogin();
        $orders     = OrderModel::getByUser($_SESSION['user_id']);
        $cartCount  = CartModel::count($_SESSION['user_id']);
        $categories = CategoryModel::getAll();
        include __DIR__ . '/../Views/orders/list.php';
    }

    public function detail(int $orderId): void
    {
        AuthMiddleware::requireLogin();
        $order = OrderModel::getById($orderId, $_SESSION['user_id']);
        if (!$order) { http_response_code(404); include __DIR__ . '/../Views/errors/404.php'; return; }

        $orderItems = OrderModel::getItems($orderId);
        $cartCount  = CartModel::count($_SESSION['user_id']);
        $categories = CategoryModel::getAll();
        include __DIR__ . '/../Views/orders/detail.php';
    }
}
