<?php require '../header.php' ; ?>
<?php
if (isset($_REQUEST ['genre'])) {
    foreach ($_REQUEST ['genre'] as $g){
    echo 'あなたの好きなジャンルは、' , $g , 'です。';
}
}else {
    echo 'あなたは、好きなジャンルを選択していません。';
}

?>
