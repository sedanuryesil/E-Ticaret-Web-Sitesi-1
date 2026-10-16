<?php

include('baglanti.php');

$iletisim_numara = $_POST["iletisim_numara"];
$iletisim_email = $_POST["iletisim_email"];
$iletisim_adres = $_POST["iletisim_adres"];

$sql = "INSERT INTO iletisim VALUES (NULL, '$iletisim_numara', '$iletisim_email', '$iletisim_adres')";
$sorgu = mysqli_query($bagno, $sql);

if ($sorgu) {
    header("Location: index.php");
    exit;
} else {
    echo "Kayıt eklenemedi.";
}
?>
