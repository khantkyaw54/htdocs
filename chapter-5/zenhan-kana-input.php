<?php require '../header.php' ; ?>
<?php
?>
<p>お名前のフリガナを入力してください。</p>
<form action="zenhan-kana-output.php" method="post">
    <input type="text" name="kana">
    <input type="submit" value="送信">
</form>
<?php require '../footer.php' ; ?>