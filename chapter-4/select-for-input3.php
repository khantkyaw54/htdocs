<?php require '../header.php'; ?>
    <?php ?>
    <form action="select-for-output.php" medthod="post" >
        <select name="num" >
                <?php
                $i = 0;
                while ($i < 10) {
                   echo '<option value="' , $i , '">' , $i , '</option>';
                     $i++;
                }
?>
        </select>

            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>