<?php require '../header.php'; ?>
<table>
	<tr><th>番号</th><th>商品名</th><th>価格</th></tr>
<?php
//p202
$pdo=new PDO('mysql:host=localhost;dbname=shop;charset=utf8',
	'staff', 'password');
//(データベース名などの)接続文字列を指定して、PDOクラスのインスタンスを作成する


foreach ($pdo->query('select * from product') as $row) {
	echo '<tr>';
	echo '<td>', $row['id'], '</td>';
	echo '<td>', $row['name'], '</td>';
	echo '<td>', $row['price'], '</td>';
	echo '</tr>';
	echo "\n";

	// echo '<p>';
	// echo $row['id'], ':';
	// echo $row['name'], ':';
	// echo $row['price'];
	// echo '</p>';


	// echo "<p>$row[id]:$row[name]:$row[price]</p>";
}

?>
</table>
<?php require '../footer.php'; ?>
