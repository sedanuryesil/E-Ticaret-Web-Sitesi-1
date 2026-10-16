<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("panel/baglanti.php");

// Sepet boşsa uyarı
if(!isset($_SESSION["sepet"]) || count($_SESSION["sepet"]) == 0){
    echo "<h3>Sepetiniz boş!</h3>";

    exit();
}

echo "<h2>Sepetiniz</h2><br>";

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Ürün</th>
        <th>Fiyat</th>
        <th>Adet</th>
        <th>Toplam</th>
        <th>Sil</th>
      </tr>";

$genel_toplam = 0;

foreach($_SESSION["sepet"] as $id => $adet){
    $sql = mysqli_query($bagno, "SELECT * FROM urunler WHERE id=$id");
    $urun = mysqli_fetch_assoc($sql);

    $toplam = $urun["fiyat"] * $adet;
    $genel_toplam += $toplam;

    echo "<tr>";
    echo "<td>".$urun["urun_adi"]."</td>";
    echo "<td>".$urun["fiyat"]." TL</td>";
    echo "<td>".$adet."</td>";
    echo "<td>".$toplam." TL</td>";
    echo "<td><a href='sepet_sil.php?id=$id'>Sil</a></td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Genel Toplam: $genel_toplam TL</h3>";

echo '<br><a href="odeme.php?tur=sepet"><button>Ödemeye Geç</button></a>';

