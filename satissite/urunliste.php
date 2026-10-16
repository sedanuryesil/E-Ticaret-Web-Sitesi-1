<?php
include('panel/baglanti.php');

$sql = "SELECT * FROM urunler";
$sorgu = mysqli_query($bagno, $sql);
?>

<h2 align="center">Ürün Listesi</h2>

<table border="1" width="80%" align="center" cellpadding="5">
<tr>
<th>ID</th>
<th>Foto</th>
<th>Ürün Adı</th>
<th>Açıklama</th>
<th>Fiyat</th>
<th>Stok</th>
<th>Kategori</th>
</tr>

<?php while($satir = mysqli_fetch_assoc($sorgu)) { ?>

<tr>
<td><?php echo $satir["id"]; ?></td>
<td><img src="foto/<?php echo $satir["resim"]; ?>" width="60"></td>
<td><?php echo $satir["urun_adi"]; ?></td>
<td><?php echo $satir["aciklama"]; ?></td>
<td><?php echo $satir["fiyat"]; ?> TL</td>
<td><?php echo $satir["stok"]; ?></td>
<td><?php echo $satir["kategori"]; ?></td>

</tr>

<?php } ?>

</table>
