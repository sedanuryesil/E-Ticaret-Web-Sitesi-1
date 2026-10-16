<?php
include('panel/baglanti.php');

$id = $_GET['id'];

// Önce mevcut stok değerini alalım
$sorgu = mysqli_query($bagno, "SELECT stok FROM urunler WHERE id = $id");
$urun = mysqli_fetch_assoc($sorgu);
$mevcut_stok = $urun['stok'];

if($mevcut_stok > 0){
    // Stoktan 1 düş
    mysqli_query($bagno, "UPDATE urunler SET stok = stok - 1 WHERE id = $id");
    echo "Satın alma başarılı! Stok 1 azaltıldı.<br>";
} else {
    echo "Bu ürün stokta yok!<br>";
}

// Ana sayfaya dön
echo '<a href="index.php">Geri Dön</a>';
?>
