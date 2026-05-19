<?php require '../header.php' ; ?>
<p>アップロードするファイルを..してください。</p>
<form action="upload-output.php" method = "post" enctype = "multipart/form-data">
    <p><input type="file" name='file'></p>
    <p><input type="submit" value='upload'></p>

</form>
<?php require '../footer.php'; ?>