session_start();
include("baglanti.php");

$kullanici = $_SESSION["mail"];

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Listesi</title>
</head>
<body>
<table width="700" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td colspan="7" align="center"><h2>Ürün Listesi</h2></td>
  </tr>
  <tr>
    <td width="30" bgcolor="#ddc488"><strong>SN</strong></td>
    <td width="150" bgcolor="#ddc488"><strong>AD</strong></td>
    <td width="100" bgcolor="#ddc488"><strong>Fiyat</strong></td>
    <td width="100" bgcolor="#ddc488"><strong>Kategori</strong></td>
    <td width="200" bgcolor="#ddc488"><strong>Açıklama</strong></td>
    <td width="60" bgcolor="#ddc488"><strong>Düzenle</strong></td>
    <td width="60" bgcolor="#ddc488"><strong>Sil</strong></td>
  </tr>
  <?php
  $sn = 0;
  include('baglanti.php');
$sql = "SELECT * FROM urunler WHERE kullanicimail = '$kullanici'";

  $sorgu = mysqli_query($bagno, $sql);
  while ($u = mysqli_fetch_array($sorgu)) {
    $sn++;
    $bg = ($sn % 2 == 1) ? "#ffffff" : "#eeeeee";
    echo "<tr bgcolor=\"$bg\">";
    echo "<td>$sn</td>";
    echo "<td>$u[1]</td>";
    echo "<td>$u[2],00 ₺</td>";
    echo "<td>$u[3]</td>";
    echo "<td>$u[4]</td>";
    echo "<td><a href='duzenle.php?id=$u[0]'>Düzenle</a></td>";
    echo "<td><a href='sil.php?id=$u[0]'>Sil</a></td>";
    echo "</tr>";
  }
  ?>
</table>
</body>
</html>
