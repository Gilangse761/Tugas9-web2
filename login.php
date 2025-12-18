<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>
    <h3>Halaman Login Sederhana</h3>
    <form action="proses_login.php" method="post">
        <table>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username"></input></td>
            </tr>

            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></input></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="login" value="Log In"></input></td>
            </tr>
        </table>
    </form>
</body>

</html>