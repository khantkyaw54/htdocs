<?php require '../header.php'; ?>
<style>
    input{
        margin: 10px;
    }

    .submit{
        margin-left: 80px;
        text-align: center;
        padding: 10px;
    }
</style>
    <p>お名前を入力してください。</p>
    <?php ?>
    <form action="price-output.php" medthod="post" >
        値段<input type="text" name="price"> 円
        <br>
        個数<input type="text" name="count">個
        <br>
            <input class='submit' type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>