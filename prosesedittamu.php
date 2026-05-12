<?php
require_once "koneksi.php";
if(isset($_POST['submit'])) {
    $sql = "UPDATE tamu 
    SET nama='$_POST[nama]', no_ktp='$_POST[ktp]',  no_hp='$_POST[hp]' WHERE id=$_GET[id]";
    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil diubah";
        header("refresh:3;url=tamu.php");
    }else {
        echo "Data gagal diubah";
    }
}
?>