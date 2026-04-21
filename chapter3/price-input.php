<?php require '../header.php'; ?>
    <p>お名前を入力してください。</p>
    <?php ?>
    <form action="price-output.php" medthod="post" >
        <input type="text" name="price"> 円
        x
        個数<input type="text" name="count">個
            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>