<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim Bilgileri Ekle</title>
</head>
<body>


<form method="post" action="iletisimekleok.php">
    <table border="1" align="center" cellpadding="5" cellspacing="0">
        <tr>
            <td colspan="2" align="center"><strong></strong></td>
        </tr>
        <tr>
            <td>İletişim Numarası:</td>
            <td><input type="text" name="iletisim_numara" size="30"></td>
        </tr>
        <tr>
            <td>İletişim Email:</td>
            <td><input type="text" name="iletisim_email" size="30"></td>
        </tr>
        <tr>
            <td>İletişim Adres:</td>
            <td><input type="text" name="iletisim_adres" size="30"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Kaydet">
                <input type="reset" value="Temizle">
            </td>
        </tr>
    </table>
</form>

</body>
</html>
