<? require '../header.php'; ?>
    <?php
    $genre =[ 'camera', 'computer', 'smartphone', 'audio', 'video'];
    ?>
    <form action="checks-output.php" medthod="post" >
        <?php
        foreach ($genre as $g) {
            echo '<input type="checkbox" name="genre[]" value="' , $g , '">' ;
            echo $g;
        }
        ?>
        <p><input type="submit" value="送信"></p>

    </form>