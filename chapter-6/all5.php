<?php require '../header.php'; ?>
<table>
<tr><th>番号</th><th>商品名</th><th>価格</th></tr>
<?php
$pdo=new PDO('mysql:host=localhost;dbname=shop;charset=utf8',
	'staff', 'password');

	function h($string) {
		return htmlspecialchars($string);
	}

	function add_td($string){
		return '<td>' . h($string) . '</td>';
	}
foreach ($pdo->query('select * from product') as $row) {
	echo '<tr>';
	echo add_td(h($row['id']));
	echo add_td(h($row['name']));
	echo add_td(h($row['price']));
	echo '</tr>';
	echo "\n";
}
?>
</table>
<?php require '../footer.php'; ?>
