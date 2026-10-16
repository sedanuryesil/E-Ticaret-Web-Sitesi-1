<?php
$resim = $_FILES["resim"]["name"];
$kisayol = $_FILES["resim"]["tmp_name"];

$saheserisim = time() . "_" . basename($resim);
$kayityeri = "../foto/" . $saheserisim;


move_uploaded_file($kisayol, $kayityeri);

include('baglanti.php'); 

$sql = "INSERT INTO galeri VALUES (NULL, '$saheserisim')";
$sorgu = mysqli_query($bagno, $sql);

if ($sorgu) {
    echo "Resim başarıyla yüklendi.";
} else {
    echo "Hata: " . mysqli_error($bagno);
}
?>
