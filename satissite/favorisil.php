<?php
session_start();
include("panel/baglanti.php");

$kullanici = $_SESSION["mail"];
$urun_id = $_GET["id"];

mysqli_query($bagno, 
    "DELETE FROM favoriler 
     WHERE kullanici_mail='$kullanici' AND urun_id=$urun_id"
);

header("Location: index.php?sayfa=favoriler");
exit();
?>
