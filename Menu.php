<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: proses_login.php");
    exit();
}

$nama = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu Utama</title>
</head>
<body>

<center>
    <h2>Selamat Datang <?php echo $nama; ?></h2>

    <p>Berikut menu navigasi Anda</p>

    <a href="menu1.php">Menu 1</a> |
    <a href="menu2.php">Menu 2</a> |
    <a href="menu3.php">Menu 3</a>

    <br><br>

    <a href="logout.php">Logout</a>
</center>

</body>
</html>