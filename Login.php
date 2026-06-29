<?php
session_start();

$users = array(
    "Ali" => "password1",
    "Bona" => "password2",
    "Charlie" => "password3",
    "Dede" => "password4",
    "Emon" => "password5"
);

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(isset($users[$username]) && $users[$username] == $password){
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: menu.php");
        exit();
    } else {
        $pesan = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Session</title>
</head>
<body>
    <h2>Form Login</h2>

    <?php
    if(isset($pesan)){
        echo "<p style='color:red;'>$pesan</p>";
    }
    ?>

    <form method="post">
        Username :
        <input type="text" name="username" required><br><br>

        Password :
        <input type="password" name="password" required><br><br>

        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>