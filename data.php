<?php
require_once "koneksi.php";

$sql = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

$data_anggota = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Anggota Perpustakaan</title>
</head>

<body>
    <h1>Data Anggota Perpustakaan</h1>

    <p><a href="form_anggota.php">+ Tambah Anggota</a></p>
    <p>Jumlah data: <?php echo $jumlah; ?></p>

    <table border="1">
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($jumlah > 0): ?>
                <?php $no = 1; ?>
                <?php foreach ($data_anggota as $row): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row["no_anggota"]); ?></td>
                        <td><?php echo htmlspecialchars($row["nama_lengkap"]); ?></td>
                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><?php echo htmlspecialchars($row["no_hp"]); ?></td>
                        <td><?php echo htmlspecialchars($row["jenis_anggota"]); ?></td>
                        <td><?php echo htmlspecialchars($row["alamat"]); ?></td>
                        <td>
                            <a href="edit_anggota.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <form action="hapus_anggota.php" method="POST" style="display: inline;"
                                onsubmit="return confirm('Anda yakin ingin menghapus data ini?');">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>