<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Sayfası</title>
</head>
<body>
    <h2>Giriş Yap</h2>
    <form action="girisok.php" method="POST">
        <table>
            <tr>
                <td>Email:</td>
                <td><input type="text" name="mail" required></td>
            </tr>
            <tr>
                <td>Şifre:</td>
                <td><input type="password" name="sifre" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Giriş Yap">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
