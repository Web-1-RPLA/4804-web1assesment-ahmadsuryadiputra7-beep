<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500045 AHMAD SURYA DIPUTRA</title>
</head>
<body>
    <h1>Data Reservasi</h1>
    <a href="index.php">Home</a>
    <a href="tambahreservasi.php">Tambah Reservasi</a> <hr>
    <table>
    <?php
    require_once "koneksi.php";
    $sql = "SELECT * FROM reservasi";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {?>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>No KTP</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        <?php
        while($row = mysqli_fetch_array($result)) {?>
            <tr>
                <td><?php echo $row['id']?></td>
                <td><?php echo $row['id_tamu']?></td>
                <td><?php echo $row['id_kamar']?></td>
                <td><?php echo $row['tanggal_checkin']?></td>
                <td><?php echo $row['tanggal_checkout']?></td>
                <td><?php echo $row['status']?></td>
                <td>
                    <a href="">Edit</a>
                    <a href="">Hapus</a>
                </td>
            </tr>
            <?php
        }
        }else {
            echo "<p>". "Belom ada data reservasi." . "<p>";
        }
            ?>
</body>
</html>