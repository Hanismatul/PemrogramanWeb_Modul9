<?php
session_start();

$users = array(
    "admin"   => "12345",
    "hilmy"   => "11111",
    "nafilah" => "22222"
);

$username = $_POST['username'];
$password = $_POST['password'];

if(!array_key_exists($username,$users))
{
    echo "<h3>Username tidak terdaftar</h3>";
    echo "<a href='index.php'>Kembali Login</a>";
}
else
{
    if($users[$username] == $password)
    {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: home.php");
    }
    else
    {
        echo "<h3>Password yang dimasukkan salah</h3>";
        echo "<a href='index.php'>Kembali Login</a>";
    }
}
?>