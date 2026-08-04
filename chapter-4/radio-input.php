<?php require '../header.php'; ?>
    <?php require 'radio-data.php'; ?>
    <form action="radio-output.php" medthod="post" >
        <?php
        foreach ($meals as $key => $value) {
            echo "<input type='radio' name='meal' value='{$key}'>{$key}<br>";
        }
        ?>
            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>