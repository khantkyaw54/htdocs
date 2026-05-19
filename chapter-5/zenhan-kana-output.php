<?php require '../header.php' ; ?>
<?php
$kana = $_REQUEST['kana'];
echo 'お名前のフリガナは「' , mb_convert_kana($kana) , '」です。';
?>
<?php require '../footer.php' ; ?>