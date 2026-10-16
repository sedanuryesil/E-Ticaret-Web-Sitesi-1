<?php
@$sy=$_GET["pg"];
switch($sy)
{
case "urunekle": include('ekle.php'); break;
case "urunliste": include('liste.php'); break;
case "sil": include("sil.php"); break;
case "duyuruekle":include('duyuru.php');break;
case "iletisimekle";include('iletisim.php');break;
default: include('bos.php'); break;
}


?>