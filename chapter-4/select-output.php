<?php
require '../header.php';
?>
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

if ($_REQUEST['seat'] === '指定') {
    echo 'you chose 指定.';
} elseif ($_REQUEST['seat'] === 'グリーン') {
    echo 'you chose グリーン.';
} else {
    echo 'you chose 自由.';
}


?>
<?php
require '../footer.php';
?>