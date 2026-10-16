<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("panel/baglanti.php");

// Sepet boşsa ödeme sayfasına girilmesin
if(!isset($_SESSION["sepet"]) || count($_SESSION["sepet"]) == 0){
    echo "<h3>Sepetiniz boş! Ödeme yapılamaz.</h3>";
    exit();
}

// SEPET TOPLAMINI HESAPLAMA
$toplam_tutar = 0;

foreach($_SESSION["sepet"] as $id => $adet){
    $sql = mysqli_query($bagno, "SELECT * FROM urunler WHERE id=$id");
    $urun = mysqli_fetch_assoc($sql);

    $toplam_tutar += $urun["fiyat"] * $adet;
}
?>
<html>
<head>
<title>Ödeme Sayfası</title>

<style>
body {
    background-color: #f1eeea;
    font-family: Georgia, serif;
}
textarea, input {
    width: 350px;
    padding: 8px;
    border: 1px solid #4b2f2f;
}
.submit-btn {
    margin-top: 20px;
    padding: 10px 20px;
    border: 1px solid #4b2f2f;
    background: none;
    cursor: pointer;
}
</style>

</head>
<body>

<h2>ÖDEME SAYFASI</h2>

<form action="odeme_ok.php" method="POST">

    <h3>Adres Bilgileri</h3>
    <textarea name="adres" required></textarea><br><br>

    <h3>Kart Bilgileri</h3>

    Kart No<br>
    <input type="text" name="kart_no" required><br><br>

    SKT<br>
    <input type="text" name="skt" placeholder="AA/YY" required><br><br>

    CVC<br>
    <input type="text" name="cvc" required><br><br>


    <input type="hidden" name="toplam" value="<?php echo $toplam_tutar; ?>">

    <button class="submit-btn" type="submit">Siparişi Tamamla</button>
</form>

<h3>Toplam Tutar: <?php echo $toplam_tutar; ?> TL</h3>

</body>
</html>
