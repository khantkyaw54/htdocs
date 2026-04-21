<?php
require '../header.php';
?>
<?php
if (isset($_REQUEST['mail'])) {
    echo 'you check the email.';
}else {
    echo 'you do not check the email.';
}
?>
<?php
require '../footer.php';
?>