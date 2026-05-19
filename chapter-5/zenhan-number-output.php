<?php require '../header.php' ; ?>
<?php
$count = mb_convert_kana($_REQUEST['count'], 'n');
if (is_numeric($count)) {
    echo  $count , '個を購入しました。';
} else {
    echo $count , 'は数値ではありません。';
}
?>
<?php require '../footer.php' ; ?>