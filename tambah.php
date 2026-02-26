<?php

require'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    // Gunakan prepared statement (?) untuk mencegah SQL injection (Keamanan)
    $sql = "INSERT INTO mahasiswa (npm,nama,jurusan) VALUES (?,?,?)";
    $stmt = $pdo->prepare($sql);

    if($stmt->execute([$nim, $nama, $jurusan])) {
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Data Mahasiswa</title>
    </head>
    <body>
        <h2>Tambah Data Mahasiswa</h2>
        <form method="POST" action="">
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama" required><br><br>

            <label for="nim">NIM:</label><br>
            <input type="text" id="nim" name="nim" required><br><br>

            <label for="jurusan">Jurusan:</label><br>
            <input type="text" id="jurusan" name="jurusan" required><br><br>

            <button type="submit" value="Simpan">Simpan</button>
            <a href="index.php">Batal</a>
        </form>
    </body>
</html>