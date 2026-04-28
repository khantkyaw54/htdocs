<?php require '../header.php'; ?>
    <?php
    $store = [
        'nagoya' => 100,
        'sakae' => 200,
        'fushimi' => 400,
        'kanayama' => 500,
        'tsurumai' => 600,
        'yabacho' => 700,
        'osu' => 800,
        'hirokoji' => 900,
        'shinsakae' => 1000
    ];

    $country = [
        'japan' => '日本',
        'usa' => 'アメリカ',
        'italy' => 'イタリア',
        'france' => 'フランス',
        'germany' => 'ドイツ',
        'china' => '中国',
        'korea' => '韓国',
        'thailand' => 'タイ',
        'vietnam' => 'ベトナム'
    ]
    ?>

    <form action="store-output.php" method="post">

        <select name="code">
            <?php
            foreach ($store as $key => $value) {
                echo '<option value="' , $value , '">' , $key , '</option>';
            }

            foreach ($country as $key => $value) {
                echo '<option value="' , $key , '">' , $value , '</option>';
            }
            ?>
        </select>
        <p><input type="submit" value="送信"></p>

    </form>
<?php require '../footer.php'; ?>