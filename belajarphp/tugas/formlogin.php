<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h1>Form Login</h1>
    <form method="POST">
        <label for="username">Username :</label>
        <input type="text" name="username"><br>
        <label for="password">Password :</label>
        <input type="password" name="password"><br>
        <input type="submit" value="submit" name="Submit">
        
    </form>
    <?php
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo $username . "<br>";
    echo $password . "<br>";
    ?>
</body>
</html>