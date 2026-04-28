<?php require '../header.php'; ?>
    <?php ?>
    <form action="select-output.php" medthod="post" >
        <select name="seat" >
            <option value="自由">自由</option>

                <option value="指定">指定</option>
                <option value="グリーン">グリーン</option>
        </select>

            <input type="submit" value="送信">

    </form>
<?php require '../footer.php'; ?>