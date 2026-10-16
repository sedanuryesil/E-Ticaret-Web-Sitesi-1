<?php
include("baglanti.php");

$id = $_GET["id"];
$sql = "SELECT * FROM urunler WHERE id = $id";
$sorgu = mysqli_query($bagno, $sql);
$satir = mysqli_fetch_array($sorgu);


$ad = $satir["ad"];
$fiyat = $satir["fiyat"];
$kategori = $satir["kategori"];
$aciklama = $satir["aciklama"];
?>

<html >
<head>
    <title>Ürün Düzenle</title>
</head>
<body>
<h2 align="center">Ürün Düzenle</h2>
<form method="post" action="duzenleok.php">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <table align="center" border="0" cellpadding="5">
    <tr>
      <td>Ürün Adı</td>
      <td><input type="text" name="ad" value="<?php echo $ad; ?>"></td>
    </tr>
    <tr>
      <td>Ürün Fiyatı</td>
      <td><input type="text" name="fiyat" value="<?php echo $fiyat; ?>"></td>
    </tr>
    <tr>
      <td>Kategori</td>
      <td><input type="text" name="kategori" value="<?php echo $kategori; ?>"></td>
    </tr>
    <tr>
      <td>Açıklama</td>
      <td><input type="text" name="aciklama" value="<?php echo $aciklama; ?>"></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" value="Güncelle">
      </td>
    </tr>
  </table>
</form>
</body>
</html>
