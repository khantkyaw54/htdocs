<?php require '../header.php' ; ?>
<?php
$password = $_REQUEST['password'];

if  (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[a-zA-Z0-9]{8,}$/', $password)) {
    echo 'パスワードは、' , $password , 'です。';
} else {
   echo  'パスワードの形式が正しくありません。';
}
?>
<?php require '../footer.php' ; ?>