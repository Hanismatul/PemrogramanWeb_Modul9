<?php
session_start();

if(!isset($_SESSION['login']))
{
    header("Location:index.php");
    exit;
}

include "header.php";
?>

<div class="container">

    <div class="header">

        <h2>Title</h2>

        Username
        <b>
            <?php echo $_SESSION['username']; ?>
        </b>

    </div>

    <div class="menu">

        <a href="link1.php">Link 1</a> |
        <a href="link2.php">Link 2</a> |
        <a href="link3.php">Link 3</a> |
        <a href="logout.php">Logout</a>

    </div>

    <div class="content">

        <h3>Ini adalah isi dari Link 3</h3>

    </div>

<?php
include "footer.php";
?>