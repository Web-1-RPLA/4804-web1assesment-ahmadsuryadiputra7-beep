<?php
require_once "koneksi.php";
if(isset($_POST['submit'])) {
    $sql = "INSERT INTO tamu (nama,no_ktp,no_hp,alamat) VALUES ('$_POST[nama]', '$_POST[ktp]', '$_POST[hp]', '$_POST[almt]')";
    if(mysqli_query($conn, $sql)) {
        echo "Data Berhasil Disimpan";
        header("refresh:3;url=tamu.php");
    }else {
        echo "Data Gagal Masuk";
    }
}
?>