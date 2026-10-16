<?php
include("panel/baglanti.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $urun_id = intval($_POST['urun_id']);
    $foto_adi = basename($_FILES['foto']['name']);
    $hedef_yol = "foto/" . $foto_adi;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $hedef_yol)) {
       
        $sql = "UPDATE urunler SET foto='$foto_adi' WHERE id=$urun_id";
        $sorgu = mysqli_query($bagno, $sql);

        if ($sorgu) {
            echo " Fotoğraf başarıyla eklendi.";
        } else {
            echo " Veritabanına kayıt hatası.";
        }
    } else {
        echo " Yükleme hatası.";
    }
}
?>


<form action="" method="POST" enctype="multipart/form-data">
    <label>Ürün Seç:</label>
    <select name="urun_id">
        <?php
        $sorgu = mysqli_query($bagno, "SELECT id, ad FROM urunler");
        while ($u = mysqli_fetch_assoc($sorgu)) {
            echo "<option value='{$u['id']}'>{$u['ad']}</option>";
        }
        ?>
    </select><br><br>

    <label>Fotoğraf Seç:</label>
    <input type="file" name="foto" required><br><br>

    <input type="submit" value="Yükle">
</form>
