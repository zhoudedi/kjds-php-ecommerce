<?php $pageTitle = '我的订单 — ShopFlow'; include __DIR__ . '/../partials/header.php'; ?>

<div class="container" style="padding-top:2rem">
    <h1>📦 我的订单</h1>
    <?php if (empty($orders)): ?>
        <div class="empty-state"><p>暂无订单</p><a href="/products" class="btn">去购物</a></div>
    <?php else: ?>
    <table class="orders-table">
        <thead>
            <tr><th>订单号</th><th>商品数量</th><th>总金额</th><th>状态</th><th>下单时间</th><th>操作</th></tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= $o['item_count'] ?> 件</td>
            <td>¥<?= number_format($o['total_amount'], 2) ?></td>
            <td><span class="status status-<?= $o['status'] ?>"><?= match($o['status']) {
                'pending'   => '待付款',
                'paid'      => '已付款',
                'shipped'   => '已发货',
                'delivered' => '已收货',
                'cancelled' => '已取消',
                default     => $o['status']
            } ?></span></td>
            <td><?= date('Y-m-d H:i', strtotime($o['created_at'])) ?></td>
            <td><a href="/orders/<?= $o['id'] ?>" class="btn btn-sm btn-outline">详情</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
