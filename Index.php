<?php
include "header.php";
?>

<div class="container">

    <div class="header">
        <h2>Title</h2>
    </div>

    <div class="content">

        <h3>Silahkan Login</h3>

        <form action="proses_login.php" method="post">

            <table align="center">

                <tr>
                    <td>Username</td>
                    <td>
                        <input type="text"
                               name="username"
                               required>
                    </td>
                </tr>

                <tr>
                    <td>Password</td>
                    <td>
                        <input type="password"
                               name="password"
                               required>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" align="center">
                        <br>
                        <input type="submit"
                               value="Submit">
                    </td>
                </tr>

            </table>

        </form>

    </div>

<?php
include "footer.php";
?>