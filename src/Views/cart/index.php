<?php $pageTitle = '购物车 — ShopFlow'; include __DIR__ . '/../partials/header.php'; ?>

<div class="container" style="padding-top:2rem">
    <h1>🛒 购物车</h1>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <p>购物车是空的</p>
            <a href="/products" class="btn">去逛逛</a>
        </div>
    <?php else: ?>
    <div class="cart-layout">
        <div class="cart-items">
            <?php foreach ($items as $item): ?>
            <div class="cart-item">
                <img src="<?= htmlspecialchars($item['image'] ?: '/assets/images/placeholder.png') ?>"
                     alt="<?= htmlspecialchars($item['name']) ?>">
                <div class="item-info">
                    <a href="/products/<?= $item['slug'] ?>"><?= htmlspecialchars($item['name']) ?></a>
                    <span class="item-price">¥<?= number_format($item['price'], 2) ?></span>
                </div>
                <form method="POST" action="/cart/update" class="qty-form">
                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>"
                           min="0" max="<?= $item['stock'] ?>" class="qty-input"
                           onchange="this.form.submit()">
                </form>
                <span class="item-subtotal">¥<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                <form method="POST" action="/cart/remove">
                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                    <button type="submit" class="btn-remove">✕</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <h3>订单摘要</h3>
            <div class="summary-row">
                <span>小计</span><span>¥<?= number_format($subtotal, 2) ?></span>
            </div>
            <div class="summary-row">
                <span>运费</span><span>免运费</span>
            </div>
            <div class="summary-row total">
                <span>合计</span><span>¥<?= number_format($subtotal, 2) ?></span>
            </div>
            <a href="/checkout" class="btn btn-lg btn-block">去结算</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
