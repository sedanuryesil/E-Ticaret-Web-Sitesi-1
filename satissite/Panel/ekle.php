<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Ekle</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="ekleok.php" enctype="multipart/form-data">
    <br>
    <table width="300" border="1" align="center" cellpadding="5" cellspacing="0">
        <tr>
            <td>Fotoğraf</td>
            <td><input type="file" name="foto" accept="image/*"></td>
        </tr>
        <tr>
            <td>Ürün Adı</td>
            <td><input type="text" name="urun_adi" size="20"></td>
        </tr>
        <tr>
            <td>Ürün Fiyatı</td>
            <td><input type="text" name="urun_fiyat" size="20"></td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td><input type="text" name="kategori" size="20"></td>
        </tr>
        <tr>
            <td>Açıklama</td>
            <td><input type="text" name="aciklama" size="20"></td>
        </tr>
        
      
        <tr>
            <td colspan="4">
                <div align="center">
                    <input type="submit" name="button" id="button" value="Kaydet" />
                    <input type="reset" name="button2" id="button2" value="Temizle" />
                </div>
            </td>
        </tr>
    </table>
    <br/>
</form>
</body>
</html>
