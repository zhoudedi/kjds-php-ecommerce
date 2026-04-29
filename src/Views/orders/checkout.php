<?php $pageTitle = '结算 — ShopFlow'; include __DIR__ . '/../partials/header.php'; ?>

<div class="container" style="padding-top:2rem; max-width:680px">
    <h1>结算</h1>
    <?php if ($error): ?>
        <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="checkout-grid">
        <div>
            <h3>订单内容</h3>
            <?php foreach ($items as $item): ?>
            <div class="checkout-item">
                <img src="<?= htmlspecialchars($item['image'] ?: '/assets/images/placeholder.png') ?>"
                     width="60" alt="">
                <div>
                    <p><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></p>
                    <span>¥<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="summary-total">合计：¥<?= number_format($subtotal, 2) ?></div>
        </div>

        <form method="POST" action="/orders/place">
            <h3>收货信息</h3>
            <label>收货地址 *</label>
            <textarea name="address" rows="3" required placeholder="省 / 市 / 区 / 详细地址"></textarea>
            <label>备注</label>
            <textarea name="note" rows="2" placeholder="如：请在工作日配送"></textarea>
            <button type="submit" class="btn btn-lg btn-block" style="margin-top:1rem">
                确认下单 ¥<?= number_format($subtotal, 2) ?>
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
