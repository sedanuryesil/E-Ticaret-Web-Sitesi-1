<?php 
session_start();
include('panel/baglanti.php');
// Formdan gelen bilgiler
$mail = $_POST["mail"];
$sifre = $_POST["sifre"];

$sql = "SELECT * FROM kullanicilar WHERE mail='$mail' AND sifre='$sifre'";
$sorgu = mysqli_query($bagno, $sql);

if (mysqli_num_rows($sorgu) > 0) {
    $_SESSION["oturum"] = true;
    $_SESSION["mail"] = $mail;  
    header("Location:index.php");
    exit();
} else {
    echo "Giriş bilgileri hatalı. Lütfen tekrar deneyin.";
}
?>
