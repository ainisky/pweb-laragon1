<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Daftar Siswa Baru</h2>
    <button class="btn-submit"><a href="input.php">Tambah Siswa</a></button>

    <table>
        <tr>
        <th>No.</th>
        <th>Nomor</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Jenis Kelamin</th>
        <th>Agama</th>
        </tr>

        <?php
        $no = 1;
        $result = mysqli_query($conn, "SELECT * FROM pendaftaran ORDER BY nomor");
        while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>$no</td>
            <td>{$row['nomor']}</td>
            <td>{$row['nama']}</td>
            <td>{$row['alamat']}</td>
            <td>{$row['jk']}</td>
            <td>{$row['agama']}</td>
        </tr>";
        $no++;
        }
        ?>
    </table>
</body>
</html>
