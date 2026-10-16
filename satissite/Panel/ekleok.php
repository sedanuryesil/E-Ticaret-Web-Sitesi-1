<?php

$urun_adi = $_POST["urun_adi"];
$urun_fiyat = $_POST["urun_fiyat"];
$kategori = $_POST["kategori"];
$aciklama = $_POST["aciklama"];


if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
   
    $foto_adi = basename($_FILES['foto']['name']);
    $foto_gecici_yol = $_FILES['foto']['tmp_name'];
    
   
    $foto_hedef_yol = '../foto/' . $foto_adi;

   
    if (move_uploaded_file($foto_gecici_yol, $foto_hedef_yol)) {
        
        $foto = $foto_adi; 
    } else {
       
        echo "Fotoğraf yüklenemedi.";
        exit;
    }
} 


include('baglanti.php');

$sql = "INSERT INTO urunler (ad, fiyat, kategori, aciklama, foto) 
        VALUES ('$urun_adi', '$urun_fiyat', '$kategori', '$aciklama', '$foto')";

$sorgu = mysqli_query($bagno, $sql);

if ($sorgu) {
    header("Location:index.php?pg=urunliste");
    exit;
} else {
    echo "Hata: " . mysqli_error($bagno);
}
?>
