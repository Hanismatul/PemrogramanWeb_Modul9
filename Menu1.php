<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: proses_login.php");
    exit();
}
?>

<h2>Halaman Menu 1</h2>
<a href="menu.php">Kembali</a>