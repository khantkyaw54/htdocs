<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<nav class="menu-list" aria-label="ショップメニュー">
    <a href="product.php" <?= $current_page === 'product.php' ? 'aria-current="page"' : '' ?>><span>商品</span></a>
    <a href="favorite-show.php" <?= $current_page === 'favorite-show.php' ? 'aria-current="page"' : '' ?>><span>お気に入り</span></a>
    <a href="history.php" <?= $current_page === 'history.php' ? 'aria-current="page"' : '' ?>><span>購入履歴</span></a>
    <a href="cart-show.php" <?= $current_page === 'cart-show.php' ? 'aria-current="page"' : '' ?>><span>カート</span></a>
    <a href="purchase-input.php" <?= $current_page === 'purchase-input.php' ? 'aria-current="page"' : '' ?>><span>購入</span></a>
    <a href="login-input.php" <?= $current_page === 'login-input.php' ? 'aria-current="page"' : '' ?>><span>ログイン</span></a>
    <a href="logout-input.php" <?= $current_page === 'logout-input.php' ? 'aria-current="page"' : '' ?>><span>ログアウト</span></a>
    <a href="customer-input.php" <?= $current_page === 'customer-input.php' ? 'aria-current="page"' : '' ?>><span>会員登録</span></a>
</nav>
