<?php require '../header.php'; ?>
    <?php require 'select-data.php'; ?>
    <form action="select-output.php" medthod="post" >
        <select name="seat" >
                <?php
                foreach ($seats as $key => $value) {
                    echo "<option value='{$key}'>{$key}</option>";
                }
                ?>


            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>