<?php session_start(); ?>

<html >
<head>
 
<title>Decolactive</title>
</head>
<body style="background-color:#E1DBCA;">

<style>  

.kategori-kutu {
 transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.kategori-kutu:hover {
 transform: scale(1.08);
box-shadow: 0 4px 15px rgba(0,0,0,0.25);
}
a {
text-decoration: none; 
  color: #f7f7f7; /* yumuşak beyaz */
 }


 }
</style>
    <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
  <td colspan="2" height="70" bgcolor="#4C583E">
<div align="left">
<div class="navbar-brand">
    <div style="display:flex; align-items:center; gap:10px;">
  <img src="/satissite/images/logo.png" 
 alt="Logo" 
style="height:80px;">
    
  <h2 style="font-family:'Poppins', sans-serif; font-weight:700; letter-spacing:2px; margin:0;">
            DECOLLECTIVE
 </h2>
</div>
</div>


                   
<div align="center"> <font size= "4"> 
 <div align="right" >
 
<a style="color:black;" href="?sayfa=anasayfa">Ana Sayfa</a> | 
<a style="color:black;" href="?sayfa=urunler">Ürünlerimiz</a> |
   
<a style="color:black;" href="?sayfa=sepet">Sepetim</a> |
<a style="color:black;" href="?sayfa=favoriler">Favorilerim</a>|
<a  style="color:black;" href="giris.php">Giriş Yap</a> |
<a style="color:black;" href="kisiekle.php">Kayıt Ol</a>

</div></font>
 </div> 
  </div>
</td>
 </tr>
  <tr><td colspan="2" height="10"></td></tr>

<tr>
<td colspan="2" align="center">
  <?php
if (isset($_GET['sayfa'])) {
  switch ($_GET['sayfa']) {
  case 'anasayfa':
  include('anasayfagetir.php');
  break;
   case 'urunler':
   include('tumurungetir.php');
 break;
                  
 case 'iletisim':
  include('iletisimgetir.php');
     break;
  default:
 echo "<p>Sayfa bulunamadı.</p>";
case 'sepet':
    include('sepet.php');
    break;
case 'favoriler':
    include('favoriler.php');
    break;
       }
   }
                
      ?>
  </td>
        </tr>
    </table>


</body>
</html>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

<footer> <div align="center">
    <h3>İletişim</h3>
    <a href="https://wa.me/90XXXXXXXXXX" target="_blank"
       style="padding:12px 20px; margin:10px; background:#4C583E; color:black;
              text-decoration:none; border-radius:8px; display:inline-block;">
        WhatsApp
    </a>

    <a href="https://instagram.com/kullaniciadi" target="_blank"
       style="padding:12px 20px; margin:10px; background:#4C583E; color:black;
              text-decoration:none; border-radius:8px; display:inline-block;">
        Instagram
    </a>

    <a href="mailto:ornek@mail.com"
       style="padding:12px 20px; margin:10px; background:#4C583E; color:black;
              text-decoration:none; border-radius:8px; display:inline-block;">
        Mail Gönder
    </a></div>
</footer>



