<?php $pageTitle = 'ShopFlow — 全部商品'; include __DIR__ . '/../partials/header.php'; ?>

<div class="hero">
    <div class="container">
        <h1>发现你喜爱的商品</h1>
        <p>精选优质商品，品质保证</p>
        <form method="GET" action="/products" class="search-form">
            <input type="text" name="q" placeholder="搜索商品..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn">搜索</button>
        </form>
    </div>
</div>

<div class="container main-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <h3>商品分类</h3>
        <ul class="category-list">
            <li><a href="/products" class="<?= !$categoryId ? 'active' : '' ?>">全部</a></li>
            <?php foreach ($categories as $cat): ?>
            <li>
                <a href="/products?category=<?= $cat['id'] ?>"
                   class="<?= $categoryId == $cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <!-- Product Grid -->
    <main>
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <p>😕 没有找到相关商品</p>
                <a href="/products" class="btn">查看全部</a>
            </div>
        <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
            <div class="product-card">
                <a href="/products/<?= $p['slug'] ?>">
                    <img src="<?= htmlspecialchars($p['image'] ?: '/assets/images/placeholder.png') ?>"
                         alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                </a>
                <div class="card-body">
                    <span class="category-tag"><?= htmlspecialchars($p['category_name'] ?? '') ?></span>
                    <h3><a href="/products/<?= $p['slug'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
                    <div class="card-footer">
                        <span class="price">¥<?= number_format($p['price'], 2) ?></span>
                        <?php if ($p['stock'] > 0): ?>
                        <form method="POST" action="/cart/add" style="display:inline">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="quantity"   value="1">
                            <button type="submit" class="btn btn-sm">加入购物车</button>
                        </form>
                        <?php else: ?>
                            <span class="out-of-stock">已售罄</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?><?= $categoryId ? "&category=$categoryId" : '' ?><?= $search ? "&q=".urlencode($search) : '' ?>"
                   class="page-link <?= $page == $i ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </main>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
