<?php require '../header.php'; ?>
よこそ、
<?php
if (isset($_REQUEST['user'])) {
    echo htmlspecialchars( $_REQUEST['user']);
}

?>
さん。
    <?php require '../footer.php'; ?>
