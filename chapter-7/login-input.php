<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<form action="login-output.php" method="post">
ログイン名<input class="login-input" type="text" name="login"><br>
パスワード<input class="password-input" type="password" name="password"><br>
<input class="submit-button" type="submit" value="ログイン">
</form>
<?php require '../footer.php'; ?>
