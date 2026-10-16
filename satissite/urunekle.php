<html>
<head>
    <meta charset="UTF-8">
    <title>Ürün Ekle</title>
</head>
<body>
<h2 align="center">Ürün Ekle</h2>
<form action="urunekleok.php" method="post" enctype="multipart/form-data">
<table align="center" cellpadding="5">
<tr>
<td>Ürün Adı:</td>
<td><input type="text" name="urun_adi" required></td>
</tr>

<tr>
<td>Açıklama:</td>
<td><textarea name="aciklama" required></textarea></td>
</tr>

<tr>
<td>Fiyat:</td>
<td><input type="text" name="fiyat" required></td>
</tr>

<tr>
<td>Stok:</td>
<td><input type="number" name="stok" required></td>
</tr>

<tr>
<td>Kategori:</td>
<td><input type="text" name="kategori" required></td>
</tr>

<tr>
<td>Fotoğraf:</td>
<td><input type="file" name="resim" required></td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" value="Ürünü Kaydet">
</td>
</tr>

</table>
</form>

</body>
</html>
