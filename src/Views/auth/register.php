<?php $pageTitle = '注册 — ShopFlow'; include __DIR__ . '/../partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>创建账户</h2>
        <p class="auth-sub">开始你的购物之旅</p>
        <?php if ($error): ?>
            <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="/register">
            <div class="form-group">
                <label>用户名</label>
                <input type="text" name="username" required autocomplete="username" placeholder="yourname">
            </div>
            <div class="form-group">
                <label>邮箱</label>
                <input type="email" name="email" required autocomplete="email" placeholder="your@email.com">
            </div>
            <div class="form-group">
                <label>密码</label>
                <input type="password" name="password" required placeholder="至少 6 位">
            </div>
            <div class="form-group">
                <label>确认密码</label>
                <input type="password" name="confirm" required placeholder="再次输入密码">
            </div>
            <button type="submit" class="btn btn-lg btn-block">注册</button>
        </form>
        <p class="auth-switch">已有账户？<a href="/login">立即登录</a></p>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
