<?php
// Formdan gelen bilgiler
$adi=$_POST["adi"];
$soyad=$_POST["soyad"];
$mail=$_POST["mail"];
$sifre=$_POST["sifre"];
include('panel/baglanti.php');


$sql="insert into kullanicilar values(NULL,'$adi','$soyad','$mail','$sifre')";
$sorgu=mysqli_query($bagno,$sql);
if($sorgu)
{
    header("location:index.php");
}
?>