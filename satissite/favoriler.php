<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("panel/baglanti.php");

$kullanici = isset($_SESSION["mail"]) ? $_SESSION["mail"] : "";

$sql = "SELECT urunler.* 
        FROM favoriler 
        JOIN urunler ON favoriler.urun_id = urunler.id
        WHERE favoriler.kullanici_mail='$kullanici'
        ORDER BY favoriler.id DESC";

$sorgu = mysqli_query($bagno, $sql);
?>


<h2 align="center">Favorilerim</h2>

<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center; margin-top:20px;">

<?php  
while ($x = mysqli_fetch_assoc($sorgu)) {
?>

<div style="border:1px solid #ccc; padding:10px; width:200px; text-align:center; border-radius:5px;">
    <img src="foto/<?php echo $x['resim']; ?>" width="150" height="150">
    <h3><?php echo $x['urun_adi']; ?></h3>
    <p><?php echo $x['fiyat']; ?> TL</p>

    <a href="favorisil.php?id=<?php echo $x['id']; ?>">
        <button>Favoriden Kaldır</button>
    </a>
</div>

<?php } ?>

</div>
