<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="container nav-inner">
        <a href="/" class="nav-brand">🛍️ ShopFlow</a>
        <div class="nav-links">
            <a href="/products">全部商品</a>
            <?php if (AuthMiddleware::isLoggedIn()): ?>
                <a href="/cart" class="cart-link">
                    购物车
                    <?php $cnt = CartModel::count($_SESSION['user_id']); if ($cnt > 0): ?>
                        <span class="badge"><?= $cnt ?></span>
                    <?php endif; ?>
                </a>
                <a href="/orders">我的订单</a>
                <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="/logout" class="btn btn-sm btn-outline">退出</a>
            <?php else: ?>
                <a href="/login" class="btn btn-sm">登录</a>
                <a href="/register" class="btn btn-sm btn-outline">注册</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="flash flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
