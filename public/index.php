<?php
/**
 * Front Controller — Router
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Models/DB.php';
require_once __DIR__ . '/../src/Models/UserModel.php';
require_once __DIR__ . '/../src/Models/ProductModel.php';
require_once __DIR__ . '/../src/Models/CategoryModel.php';
require_once __DIR__ . '/../src/Models/CartModel.php';
require_once __DIR__ . '/../src/Models/OrderModel.php';
require_once __DIR__ . '/../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/ProductController.php';
require_once __DIR__ . '/../src/Controllers/CartController.php';
require_once __DIR__ . '/../src/Controllers/OrderController.php';

session_set_cookie_params(['lifetime' => SESSION_LIFETIME, 'samesite' => 'Lax']);
session_start();

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Routes
$routes = [
    'GET'  => [
        '/'              => fn() => (new ProductController)->index(),
        '/products'      => fn() => (new ProductController)->index(),
        '/login'         => fn() => (new AuthController)->loginPage(),
        '/register'      => fn() => (new AuthController)->registerPage(),
        '/logout'        => fn() => (new AuthController)->logout(),
        '/cart'          => fn() => (new CartController)->index(),
        '/checkout'      => fn() => (new OrderController)->checkout(),
        '/orders'        => fn() => (new OrderController)->list(),
    ],
    'POST' => [
        '/login'         => fn() => (new AuthController)->login(),
        '/register'      => fn() => (new AuthController)->register(),
        '/cart/add'      => fn() => (new CartController)->add(),
        '/cart/update'   => fn() => (new CartController)->update(),
        '/cart/remove'   => fn() => (new CartController)->remove(),
        '/orders/place'  => fn() => (new OrderController)->place(),
    ],
];

// Dynamic route matching
if (isset($routes[$method][$uri])) {
    $routes[$method][$uri]();
} elseif (preg_match('#^/products/([a-z0-9-]+)$#', $uri, $m)) {
    (new ProductController)->detail($m[1]);
} elseif (preg_match('#^/orders/(\d+)$#', $uri, $m)) {
    (new OrderController)->detail((int)$m[1]);
} else {
    http_response_code(404);
    include __DIR__ . '/../src/Views/errors/404.php';
}
