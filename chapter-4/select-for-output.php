```PHP
<?php require '../header.php'; ?>
<?php require 'select-for-data.php'; ?>
<?php
// 個数の判定
$count = $_REQUEST['count'];

$is_error = 0; // エラーがあれば 1 にする

if (!preg_match('/^[0-9]+$/', $count)) {
    echo '個数を数値で入力してください。';
    $is_error = 1;
}

if ($count >= $number) {
    echo '個数が多すぎます';
    $is_error = 1;
}

// 判定でエラーがなければ、$is_errorが0
// 判定でどこかにエラーがあれば $is_error 1
if ($is_error == 0) {
    echo $_REQUEST['count'];
    echo '個をカートに入れました';
}

?>
<?php require '../footer.php'; ?>
```