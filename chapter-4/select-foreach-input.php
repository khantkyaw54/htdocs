<?php require '../header.php'; ?>
    <?php ?>
    <form action="select-foreach-output.php" medthod="post" >
        <select name="color" >

                <?php
                // $color = ['赤', '青', '緑', '黄', '紫' , '黒', '白' , '灰色' ]; // new style array
                $color = array('赤', '青', '緑', '黄', '紫' , '黒', '白' , '灰色' );// wordpress
                foreach ($color as $c) {
                        echo '<option value="' , $c , '">' , $c , '</option>';
                }
                ?>




        </select>

            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>