<?php
include('panel/baglanti.php'); 

// Eğer kategori parametresi geldiyse filtrele
if (isset($_GET['kategori'])) {
    $kategori = mysqli_real_escape_string($bagno, $_GET['kategori']);
    $sql = "SELECT * FROM urunler WHERE kategori='$kategori' ORDER BY id DESC";
    echo "<h2 style='text-align:center;'>Kategori: $kategori</h2>";
} else {
    // kategori yoksa tüm ürünleri göster
    $sql = "SELECT * FROM urunler ORDER BY id DESC";
    echo "<h2 style='text-align:center;'>Tüm Ürünler</h2>";
}

$sorgu = mysqli_query($bagno, $sql);
?>

<html>
<head>
</head>
<body>

<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center; margin-top:20px;">

<?php
while ($x = mysqli_fetch_array($sorgu)) {
?>

    <div style="border:1px solid #ccc; padding:10px; width:200px; text-align:center; border-radius:5px;">

        <img src="foto/<?php echo $x['resim']; ?>" width="150" height="150" style="object-fit:cover;">
        <h3><?php echo $x['urun_adi']; ?></h3>
        <p><?php echo $x['fiyat']; ?> TL</p>
        <p>Stok: <?php echo $x['stok']; ?></p>

        <a href="sepete_ekle.php?id=<?php echo $x['id']; ?>">
            <button>Sepete Ekle</button>
        </a>

<a href="favoriekle.php?id=<?php echo $x['id']; ?>">
    <button>Favorilere Ekle</button>
</a>





        <p>Kategori: <?php echo $x['kategori']; ?></p>
    </div>

<?php } ?>


</div>


</body>
</html>
