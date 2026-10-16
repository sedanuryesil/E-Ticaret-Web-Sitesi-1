<?php
$i=$_GET["id"];
include('baglanti.php');
$sql="delete from urunler where id=$i";
$sorgu=mysqli_query($bagno,$sql);
if($sorgu)
{
header("Location:index.php?pg=urunliste");
}
else
{
echo "HATA";
}

?>