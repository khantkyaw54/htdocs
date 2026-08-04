<?php require '../header.php'; ?>
<?php require 'select-foreach-data.php'; ?>

<form action="select-foreach-output.php" method="post">
    <select name="color">
        <?php
        // 色を表示する
        foreach($color as $c) {
            // $c に、$color の各要素が順に入る
            echo '<option value="', $c ,'">', $c ,'</option>';
        }
        ?>

        foreach(元の配列 as 要素一個ずつ){
            各要素の処理をかく
        }
    </select>
<p><input type="submit" value="確定"></p>
</form>
<?php require '../footer.php'; ?>