<?php
require_once "koneksi.php";

// Pastikan ada parameter id pada URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: data.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data anggota berdasarkan id
$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $anggota = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$anggota) {
        die("Data anggota tidak ditemukan.");
    }
} else {
    die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .batal { margin-left: 10px; text-decoration: none; color: #555; }
    </style>
</head>
<body>
    <h1>Edit Data Anggota Perpustakaan</h1>

    <form action="proses_edit_anggota.php" method="post">
        <!-- Hidden input untuk menyimpan id anggota -->
        <input type="hidden" name="id" value="<?php echo $anggota['id']; ?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?php echo htmlspecialchars($anggota['no_anggota']); ?>">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($anggota['nama_lengkap']); ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($anggota['email']); ?>">

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($anggota['no_hp']); ?>">

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa" <?php echo ($anggota['jenis_anggota'] === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
            <option value="Dosen" <?php echo ($anggota['jenis_anggota'] === 'Dosen') ? 'selected' : ''; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?php echo ($anggota['jenis_anggota'] === 'Tenaga Kependidikan') ? 'selected' : ''; ?>>Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"><?php echo htmlspecialchars($anggota['alamat']); ?></textarea>

        <div>
            <button type="submit">Simpan Perubahan</button>
            <a href="data.php" class="batal">Batal</a>
        </div>
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .batal { margin-left: 10px; text-decoration: none; color: #555; }
    </style>
</head>
<body>
    <h1>Edit Data Anggota Perpustakaan</h1>

    <form action="proses_edit_anggota.php" method="post">
        <!-- Hidden input untuk menyimpan id anggota -->
        <input type="hidden" name="id" value="<?php echo $anggota['id']; ?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?php echo htmlspecialchars($anggota['no_anggota']); ?>">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($anggota['nama_lengkap']); ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($anggota['email']); ?>">

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($anggota['no_hp']); ?>">

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa" <?php echo ($anggota['jenis_anggota'] === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
            <option value="Dosen" <?php echo ($anggota['jenis_anggota'] === 'Dosen') ? 'selected' : ''; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?php echo ($anggota['jenis_anggota'] === 'Tenaga Kependidikan') ? 'selected' : ''; ?>>Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"><?php echo htmlspecialchars($anggota['alamat']); ?></textarea>

        <div>
            <button type="submit">Simpan Perubahan</button>
            <a href="data.php" class="batal">Batal</a>
        </div>
    </form>
</body>
</html>