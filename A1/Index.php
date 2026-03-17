<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload</title>
</head>
<body>
    <form class="uploadform" action="upload.php" method="post" enctype="multi-part/form" onsubmit='showspinner()'>
        <h1>Select A File to Upload</h1>
        <input type="file" name='filetoupload' id="filetoupload">
        <input type="submit" value="Upload File" name="submit">
    </form>
</body>
</html>