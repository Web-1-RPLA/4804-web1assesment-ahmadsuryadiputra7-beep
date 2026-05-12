<?php

require_once "koneksi.php";

$id = $_GET['id'];

$query = "DELETE from tamu where id=" . $id;

if (mysqli_query($conn, $query)) {
    header("refresh:3;url=tamu.php");
    echo "Data berhasil dihapus";
}else {
    echo "Data gagal dihapus";
}

?>