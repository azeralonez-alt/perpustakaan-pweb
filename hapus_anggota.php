<?php
require_once 'koneksi.php';

// Pastikan request menggunakan metode POST dan data id dikirimkan
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    $query = "DELETE FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data.php");
            exit;
        } else {
            die("Gagal Menghapus Data: " . mysqli_stmt_error($stmt));
        }
    } else {
        die("Query error: " . mysqli_error($koneksi));
    }
} else {
    // Jika diakses langsung tanpa POST id, kembalikan ke data.php
    header("Location: data.php");
    exit;
}
