<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>METHOD = POST</h1>
    <form method="POST">
        <input type="text" name="nama">
        <input type="submit" value="submit" name="Submit">
        
    </form>
    <?php
    $nama = $_POST['nama'];
    echo $nama;
    ?>
</body>
</html>