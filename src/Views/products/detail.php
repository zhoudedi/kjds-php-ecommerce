<?php $pageTitle = htmlspecialchars($product['name']) . ' — ShopFlow'; include __DIR__ . '/../partials/header.php'; ?>

<div class="container" style="padding-top:2rem">
    <nav class="breadcrumb">
        <a href="/">首页</a> › <a href="/products">全部商品</a> › <?= htmlspecialchars($product['name']) ?>
    </nav>

    <div class="product-detail">
        <div class="product-image">
            <img src="<?= htmlspecialchars($product['image'] ?: '/assets/images/placeholder.png') ?>"
                 alt="<?= htmlspecialchars($product['name']) ?>">
        </div>
        <div class="product-info">
            <span class="category-tag"><?= htmlspecialchars($product['category_name'] ?? '') ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <div class="price-large">¥<?= number_format($product['price'], 2) ?></div>
            <p class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <div class="stock-info">
                <?php if ($product['stock'] > 0): ?>
                    <span class="in-stock">✅ 有货 (库存 <?= $product['stock'] ?> 件)</span>
                <?php else: ?>
                    <span class="out-of-stock">❌ 已售罄</span>
                <?php endif; ?>
            </div>

            <?php if ($product['stock'] > 0): ?>
            <form method="POST" action="/cart/add" class="add-to-cart-form">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <div class="qty-selector">
                    <label>数量：</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                </div>
                <button type="submit" class="btn btn-lg">🛒 加入购物车</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
