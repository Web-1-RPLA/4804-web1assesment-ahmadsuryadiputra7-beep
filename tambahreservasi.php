<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500045 AHMAD SURYA DIPUTRA</title>
</head>
<body>
    <h1>Tambah Kamar Baru</h1>
    <form action="prosesreservasi.php" method="POST">
        Tamu <br>
        <select name="tamu">
            <?php
            require_once "koneksi.php";
            $sql = "SELECT nama from tamu";
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_array($result)) {?>
                <option value="<?php echo $row['nama']?>"><?php echo $row['nama']?></option>
                <?php
                }
            }else {?>
            <option value="">Tidak ada tamu</option>
            <?php
            }
            ?>
        </select> <br>
        Kamar <br>
        <select name="kamar">
            <?php
            require_once "koneksi.php";
            $sql = "SELECT nomor_kamar from kamar";
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_array($result)) {?>
                <option value="<?php echo $row['nomor_kamar']?>"><?php echo $row['nomor_kamar']?></option>
                <?php
                }
            }
            ?>
        </select><br>
        Tanggal Chek-in <br>
        <input type="date" name="chekin"> <br>
        Tanggal Chek-out <br>
        <input type="date" name="chekout"> <br>
        <button type="submit" name="submit">Simpan Reservasi</button>
        <a href="reservasi.php">batal</a>
    </form>
</body>
</html>