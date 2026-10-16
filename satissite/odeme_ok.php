<?php
// Veritabanı bağlantısı
$baglan = mysqli_connect("localhost", "root", "", "satissite");

if (!$baglan) {
    die("Bağlantı hatası: " . mysqli_connect_error());
}

$adres = $_POST['adres'];
$kart_no = $_POST['kart_no'];
$skt = $_POST['skt'];
$cvc = $_POST['cvc'];
$toplam = $_POST['toplam'];

$sql = "INSERT INTO siparisler (adres, kart_no, skt, cvc, toplam_tutar) 
        VALUES ('$adres', '$kart_no', '$skt', '$cvc', '$toplam')";

if (mysqli_query($baglan, $sql)) {
    echo "<h2>Sipariş başarıyla oluşturuldu!</h2>";
    echo "<p>Toplam Tutar: $toplam TL</p>";
} else {
    echo "Hata: " . mysqli_error($baglan);
}

mysqli_close($baglan);
?>
