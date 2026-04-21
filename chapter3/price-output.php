<?php require '../header.php'; ?>
    <?php
    const TAX = 0.1;
    $price = $_REQUEST['price'];
    $count = $_REQUEST['count'];
    echo $price, "円 x";
    echo $count, "個 = ";
    echo $_price * $count, "円";
    echo "the tax is";
    echo $price * $count * TAX, "円";
    ?>
<?php require '../footer.php'; ?>