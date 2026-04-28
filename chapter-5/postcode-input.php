<?php require '../header.php' ; ?>
<p>郵便番号を入力してください。</p>
<form action="postcode-output.php" method="post">
    <input type="text" name="postcode">
    <input type="submit" value="送信">
</form>
<?php require '../footer.php' ; ?>