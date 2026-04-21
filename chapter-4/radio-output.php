<?php
require '../header.php';
?>
<?php
switch ($_REQUEST['meal']) {
    case '和食':
        echo 'you chose 和食.';
        break;
    case '洋食':
        echo 'you chose 洋食.';
        break;
    case '中華':
        echo 'you chose 中華.';
}
?>
<?php
require '../footer.php';
?>