<?php
require_once "koneksi.php";
$id = $_GET['id'];
$sql = "SELECT * from tamu WHERE id=$id";

$row = mysqli_fetch_array(mysqli_query($conn,$sql));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500045 AHMAD SURYA DIPUTRA</title>
</head>
<body>
    <h1>Edit Data Tamu</h1>
    <form action="prosesedittamu.php?id=<?php echo $id?>" method="POST">
        Nama Lengkap <br>
        <input type="text" name="nama" value="<?php echo $row['nama']?>"> <br>
        No KTP <br>
        <input type="text" name="ktp" value="<?php echo $row['no_ktp']?>"> <br>
        No HP <br>
        <input type="text" name="hp" value="<?php echo $row['no_hp']?>"> <br>
        Alamat <br>
        <input type="text" name="almt" value="<?php echo $row['alamat']?>"> <br>
        <button type="submit" name="submit">Update Tamu</button>
        <a href="tamu.php">batal</a>
    </form>
    
</body>
</html>
