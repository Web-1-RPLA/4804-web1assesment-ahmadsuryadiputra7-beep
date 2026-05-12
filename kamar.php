<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500045 AHMAD SURYA DIPUTRA</title>
     <style>
        table{
            width:100%;
            border-collapse: collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
        }
        body {
            
        }
    </style>
</head>
<body>
    <h1>Data Kamar</h1>
    <a href="index.php">Home</a>
    <a href="tambahkamar.php">Tambah Kamar</a> <hr>
    <table>
    <?php
    require_once "koneksi.php";
    $sql = "SELECT * FROM kamar";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {?>
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        <?php
        while($row = mysqli_fetch_array($result)) {?>
            <tr>
                <td><?php echo $row['id']?></td>
                <td><?php echo $row['nomor_kamar']?></td>
                <td><?php echo $row['tipe_kamar']?></td>
                <td>Rp <?php echo $row['harga_per_malam']?></td>
                <td><?php echo $row['status']?></td>
                <td>
                    <a href="">Edit</a>
                    <a href="">Hapus</a>
                </td>
            </tr>
            <?php
        }
        }else {
            echo "<p>". "Belom ada data kamar." . "<p>";
        }
            ?>
</table>
</body>
</html>