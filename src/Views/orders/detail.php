<?php $pageTitle = "订单 #{$order['id']} — ShopFlow"; include __DIR__ . '/../partials/header.php'; ?>

<div class="container" style="padding-top:2rem; max-width:700px">
    <a href="/orders" class="back-link">← 返回订单列表</a>
    <h1>订单 #<?= $order['id'] ?></h1>
    <p>下单时间：<?= date('Y-m-d H:i:s', strtotime($order['created_at'])) ?></p>
    <p>状态：<span class="status status-<?= $order['status'] ?>"><?= match($order['status']) {
        'pending' => '待付款', 'paid' => '已付款', 'shipped' => '已发货',
        'delivered' => '已收货', 'cancelled' => '已取消', default => $order['status']
    } ?></span></p>
    <p>收货地址：<?= htmlspecialchars($order['address']) ?></p>
    <?php if ($order['note']): ?>
    <p>备注：<?= htmlspecialchars($order['note']) ?></p>
    <?php endif; ?>

    <h3 style="margin-top:1.5rem">订单内容</h3>
    <table class="orders-table">
        <thead><tr><th>商品</th><th>单价</th><th>数量</th><th>小计</th></tr></thead>
        <tbody>
        <?php foreach ($orderItems as $item): ?>
        <tr>
            <td>
                <img src="<?= htmlspecialchars($item['image'] ?: '') ?>" width="40" style="vertical-align:middle;border-radius:4px;margin-right:8px">
                <a href="/products/<?= $item['slug'] ?>"><?= htmlspecialchars($item['name']) ?></a>
            </td>
            <td>¥<?= number_format($item['unit_price'], 2) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>¥<?= number_format($item['unit_price'] * $item['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3" style="text-align:right"><strong>合计</strong></td>
                <td><strong>¥<?= number_format($order['total_amount'], 2) ?></strong></td></tr>
        </tfoot>
    </table>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
