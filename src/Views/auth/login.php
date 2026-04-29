<?php $pageTitle = '登录 — ShopFlow'; include __DIR__ . '/../partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>欢迎回来</h2>
        <p class="auth-sub">请登录你的账户</p>
        <?php if ($error): ?>
            <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="/login">
            <div class="form-group">
                <label>邮箱</label>
                <input type="email" name="email" required autocomplete="email" placeholder="your@email.com">
            </div>
            <div class="form-group">
                <label>密码</label>
                <input type="password" name="password" required autocomplete="current-password" placeholder="••••••">
            </div>
            <button type="submit" class="btn btn-lg btn-block">登录</button>
        </form>
        <p class="auth-switch">还没有账户？<a href="/register">立即注册</a></p>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
