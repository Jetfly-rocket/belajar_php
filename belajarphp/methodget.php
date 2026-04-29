<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="GET"> 
        <input type="text" name="nama">
        <input type="number" name="Umur">
        <input type="submit" name="submit" value="kirim">
    </form>

    <?php 
    if ($_GET){
        echo "Nama : " . $_GET ["nama"];
        echo "<br>";
        echo "Umur : " . $_GET ["Umur"] . " Tahun";
    }
    ?>
</body>
</html>