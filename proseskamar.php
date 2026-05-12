<?php
require_once "koneksi.php";
if(isset($_POST['submit'])) {
    $sql = "INSERT INTO kamar (nomor_kamar,tipe_kamar,harga_per_malam) VALUES ('$_POST[noK]', '$_POST[kategori]', '$_POST[harga]')";
    if(mysqli_query($conn, $sql)) {
        echo "Data Berhasil Disimpan";
        header("refresh:3;url=kamar.php");
    }else {
        echo "Data Gagal Masuk";
    }
}
?>