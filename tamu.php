<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500045 AHMAD SURYA DIPUTRA</title>
    <script>
        function confirmDelete(id){
            if (confirm("Hapus Data ini?") == true) {
                window.location.href = 'hapustamu.php?id=' + id;
            }
        }
    </script>

    <style>
        table{
            width:100%;
            border-collapse: collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
        }
    </style>
</head>
<body>
    <h1>Data Tamu</h1>
    <a href="index.php">Home</a>
    <a href="tambahTamu.php">Tambah Tamu</a><hr>
    <table>
    <?php
    require_once "koneksi.php";
    $sql = "SELECT * FROM tamu";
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
                <td><?php echo $row['nama']?></td>
                <td><?php echo $row['no_ktp']?></td>
                <td><?php echo $row['no_hp']?></td>
                <td><?php echo $row['alamat']?></td>
                <td>
                    <a href="edittamu.php?id=<?php echo $row['id']?>">Edit</a>
                    <a href="#" onclick="confirmDelete(<?php echo $row['id']?>)">Hapus</a>
                </td>
            </tr>
            <?php
        }
        }else {
            echo "<p>". "Belom ada data tamu." . "<p>";
        }
            ?>
    </table>
</body>
</html>