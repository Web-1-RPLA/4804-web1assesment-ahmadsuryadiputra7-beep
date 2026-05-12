<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4904 607062500045 AHMAD SURYA DIPUTRA</title>
</head>
<body>
    <h1>Tambah Kamar Baru</h1>
    <form action="proseskamar.php" method="POST">
        No Kamar <br>
        <input type="text" name="noK"> <br>
        Tipe Kamar <br>
        <select name="kategori">
            <option value="Single">Single</option>
            <option value="Double">Double</option>
        </select><br>
        Harga per Malam <br>
        <input type="text" name="harga"> <br>
        <button type="submit" name="submit">Simpan Kamar</button>
        <a href="kamar.php">batal</a>
    </form>
</body>
</html>