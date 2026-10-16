<?php
include("panel/baglanti.php");

$sql = "SELECT DISTINCT kategori FROM urunler ORDER BY kategori ASC";
$sorgu = mysqli_query($bagno, $sql);
?>

<div style="margin-top:40px;"> 

    <h2 style="text-align:center; margin-bottom:30px;">Kategoriler</h2>

    <div style="
        display:flex; 
        flex-wrap:wrap; 
        gap:25px; 
        justify-content:center; 
        padding-bottom:60px; 
    ">

    <?php while($kat = mysqli_fetch_assoc($sorgu)) { ?>

     <div class="kategori-kutu" style="
    border:1px solid #ccc; 
    padding:50px; 
    width:160px; 
    text-align:center; 
    border-radius:5px;
    background:#768064;
">
 <a href="tumurungetir.php?kategori=<?php echo $kat['kategori']; ?>" 
            style="text-decoration:none; color:black; font-size:18px; font-weight:bold;">
                <?php echo $kat['kategori']; ?>
            </a>
        </div>

    <?php } ?>

    </div>

</div>
