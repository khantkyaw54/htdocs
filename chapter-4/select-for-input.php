<?php require '../header.php'; ?>
    <?php ?>
    <form action="select-for-output.php" medthod="post" >
        <select name="num" >
                <!-- <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option> -->

                <?php
                for($i=0; $i<10; $i++){
                    echo '<option value="' , $i , '">' , $i , '</option>';
                }
                ?>




        </select>

            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>