<?php
require 'config.php';

// Pastikan ada parameter id
if (!isset($_GET['id'])) {
    die("ID tidak diberikan.");
}

$id = (int) $_GET['id'];

// Hapus data berdasarkan ID
$sql = "DELETE FROM pesan_terenkripsi WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
$sukses = mysqli_stmt_execute($stmt);

if ($sukses) {
    // Kembali ke index setelah berhasil
    header("Location: index.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_error($koneksi));
}
