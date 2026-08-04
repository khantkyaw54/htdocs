<?php require '../header.php'; ?>
    <?php
    define('TAX', 0.1);
    // $price = $_REQUEST['price'];
    // $count = $_REQUEST['count'];
    // echo $price, "円 x";
    // echo $count, "個 = ";
    // echo $price * $count, "円";
    // echo "<br>the tax is";
    // echo $price * $count * TAX, "円";
    if (!preg_match('/^\d+(\.\d+)?$/', $_REQUEST['price']) || !preg_match('/^\d+(\.\d+)?$/', $_REQUEST['count'])) {
        echo "値段と個数は数字で入力してください。";
    } else {
        // TAX is already defined globally
        $price = htmlspecialchars($_REQUEST['price'], ENT_QUOTES, 'UTF-8');
        $count = htmlspecialchars($_REQUEST['count'], ENT_QUOTES, 'UTF-8');
        if (!is_numeric($price) || !is_numeric($count) || $price <= 0 || $count <= 0) {
            echo "値段と個数は正の数で入力してください。";
        } else {
            echo $price, "円 x";
            echo $count, "個 = ";
            echo $price * $count, "円";
            echo "<br>the tax is";
            echo $price * $count * TAX, "円";
        }
    }

    ?>
<?php require '../footer.php'; ?>