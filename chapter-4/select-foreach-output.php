<?php require '../header.php'; ?>
<?php require 'select-foreach-data.php'; ?>
<?php
// color が適切かどうかをチェックする
$selected_color = $_REQUEST['color'];

// in_array(A, B)
// 配列Bの中に、Aがあるかどうかを調べる
if (in_array($selected_color, $color)) {
    echo '色は';
    echo $selected_color;
}else{
    echo '色を選択してください。';
}
?>
<?php require '../footer.php'; ?>