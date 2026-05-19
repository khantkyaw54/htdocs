<?php require '../header.php' ; ?>

<p>パスワードを入力してください。</p>
<p>(<strong style = "color : red">must be </strong> at least 8 characters, small letter , capital letter , numbers )</p>
<form action = "password-output.php" method="post">
    <input type="password" name="password">
    <input type="submit" value="送信">
</form>
<?php require '../footer.php';?>