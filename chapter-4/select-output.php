<?php
require '../header.php';
?>
<?php require 'select-data.php'; ?>
<?php
// switch ($_REQUEST['seat']) {

//     case '指定':
//         echo 'you chose 指定.';
//         break;
//     case 'グリーン':
//         echo 'you chose グリーン.';
//         break;
//         default:
//         echo 'you chose 自由.';
//         break;

// }

// if ($_REQUEST['seat'] === 'A席') {
//     echo 'you chose A席.';
// } elseif ($_REQUEST['seat'] === 'B席') {
//     echo 'you chose B席.';
// } elseif ($_REQUEST['seat'] === 'C席') {
//     echo 'you chose C席.';
// } else {
//     echo 'you chose 未選択.';
// }

$seat = $_REQUEST['seat'];
echo $seats[$seat] . "円の席を選択しました。";


?>
<?php
require '../footer.php';
?>