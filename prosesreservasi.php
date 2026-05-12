<?php
require_once "koneksi.php";
if(isset($_POST['submit'])) {
    $sql = "INSERT INTO reservasi (id_tamu,id_kamar,tanggal_checkin,tanggal_checkout) VALUES ('$_POST[tamu]', '$_POST[kamar]', '$_POST[chekin]', '$_POST[chekout]')";
    if(mysqli_query($conn, $sql)) {
        echo "Data Berhasil Disimpan";
        header("refresh:3;url=kamar.php");
    }else {
        echo "Data Gagal Masuk";
    }
}
?>