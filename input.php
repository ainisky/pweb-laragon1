<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penerimaan Siswa Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Form Pendaftaran Siswa Baru</h2>
    <form method="POST" action="">
        <label>Nomor Pendaftaran:</label><br>
        <input type="text" name="nomor" maxlength="6" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" rows="3" cols="30" required></textarea><br><br>

        <label>Jenis Kelamin:</label><br>
        <input type="radio" name="jk" value="L" required> Laki-laki
        <input type="radio" name="jk" value="P" required> Perempuan
        <br><br>

        <label>Agama:</label><br>
        <input type="text" name="agama" required><br><br>
        </select><br><br>

        <button type="submit" name="submit" class="btn-submit">Daftar</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $nomor  = $_POST['nomor'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jk     = $_POST['jk'];
    $agama  = $_POST['agama'];

    $query = "INSERT INTO pendaftaran (nomor, nama, alamat, jk, agama)
                VALUES ($nomor, '$nama', '$alamat', '$jk', '$agama')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
