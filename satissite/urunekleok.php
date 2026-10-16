<?php
session_start();
include('panel/baglanti.php');

// Formdan gelen bilgiler
$urun_adi = $_POST["urun_adi"];
$aciklama = $_POST["aciklama"];
$fiyat = $_POST["fiyat"];
$stok = $_POST["stok"];
$kategori = $_POST["kategori"];

// Fotoğraf yükleme
$dosya_adi = $_FILES["resim"]["name"];
$dosya_yolu = "foto/" . $dosya_adi;

move_uploaded_file($_FILES["resim"]["tmp_name"], $dosya_yolu);

// Veritabanına ekleme
$sql = "INSERT INTO urunler (urun_adi, aciklama, fiyat, stok, kategori, resim)
        VALUES ('$urun_adi', '$aciklama', '$fiyat', '$stok', '$kategori', '$dosya_adi')";

$sorgu = mysqli_query($bagno, $sql);

if($sorgu){
    header("Location: urunliste.php");
    exit();
} else {
    echo "Ürün eklenemedi! MySQL Hatası: " . mysqli_error($bagno);
}
?>
