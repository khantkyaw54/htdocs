<?php require '../header.php' ; ?>
<?php
$postcode = $_REQUEST ['postcode'] ;
if (preg_match('/^[0-9]{3}-[0-9]{4}$/', $postcode)) {
    echo '郵便番号は、' , $postcode , 'です。';
} else {
    echo $postcode, '郵便番号の形式が正しくありません。';
}
?>
<?php require '../footer.php' ; ?>