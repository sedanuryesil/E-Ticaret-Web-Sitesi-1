<?php
session_start();
include("panel/baglanti.php");

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$urun_id = $_GET["id"];

// Sepet yoksa oluştur
if (!isset($_SESSION["sepet"])) {
    $_SESSION["sepet"] = [];
}

// Ürün sepette varsa 1 artır, yoksa ekle
if (isset($_SESSION["sepet"][$urun_id])) {
    $_SESSION["sepet"][$urun_id] += 1;
} else {
    $_SESSION["sepet"][$urun_id] = 1;
}

header("Location: index.php?sayfa=sepet");
exit();
?>
