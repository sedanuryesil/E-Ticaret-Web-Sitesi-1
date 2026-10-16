<?php
include('baglanti.php');

$id = $_POST['id'];
$ad = $_POST['ad'];
$fiyat = $_POST['fiyat'];
$kategori = $_POST['kategori'];
$aciklama = $_POST['aciklama'];

$sql = "UPDATE urunler SET 
    ad = '$ad', 
    fiyat = '$fiyat', 
    kategori = '$kategori', 
    aciklama = '$aciklama' 
    WHERE id = $id";

$sorgu = mysqli_query($bagno, $sql);

if ($sorgu) {
    header("Location: index.php?pg=urunliste"); // Güncelleme sonrası ürün listesine yönlendirme
} else {
    echo "Hata oluştu: " . mysqli_error($bagno);
}
?>
