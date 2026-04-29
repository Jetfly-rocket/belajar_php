<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       <h1>Biodata</h1>
    <form method="POST">
        <label for="nama">Nama :</label>
        <input type="text" name="nama"> <br>
        <label for="usia">Umur : </label>
        <input type="number" name="usia"> <br>
        <label for="jurusan">Jurusan :</label>
        <input type="text" name="jurusan"><br>
        <label for="alamat">Alamat :</label>
        <input type="text" name="alamat"><br>
        <input type="submit" value="submit" name="Submit">
        
    </form>
    <?php
    $nama = $_POST['nama'];
    $usia = $_POST['usia'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];
    echo "Nama : " . $nama . "<br>";
    echo "Usia : " . $usia . " Tahun" . "<br>";
    echo "Jurusan : " . $jurusan . "<br>";
    echo "Alamat : " . $alamat;
    ?>
</body>
</html>