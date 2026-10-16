<?php
session_start();
include("panel/baglanti.php");


if (!isset($_SESSION["mail"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["mail"];
$urun_id = $_GET["id"];

$kontrol = mysqli_query($bagno, 
    "SELECT * FROM favoriler 
     WHERE kullanici_mail='$kullanici' AND urun_id=$urun_id"
);

if (mysqli_num_rows($kontrol) == 0) {
    mysqli_query($bagno, 
        "INSERT INTO favoriler (kullanici_mail, urun_id) 
         VALUES ('$kullanici', $urun_id)"
    );
}

header("Location: index.php?sayfa=favoriler");
exit();
?>
