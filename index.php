<?php
// ambil koneksi dan fungsi xor
require 'config.php';
require 'functions.php';

// ambil semua data dari tabel
$sql = "SELECT * FROM pesan_terenkripsi ORDER BY id DESC";
$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Kriptografi XOR</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #999;
        }
        th, td {
            padding: 8px 10px;
            text-align: left;
        }
        a.button {
            display: inline-block;
            padding: 8px 12px;
            margin-bottom: 10px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.button:hover {
            background-color: #45a049;
        }
        .actions a {
            margin-right: 5px;
        }
    </style>
</head>
<body>

    <h1>Daftar Pesan Terenkripsi (Stream XOR)</h1>

    <a href="create.php" class="button">+ Tambah Data Baru</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Plaintext (hasil dekripsi)</th>
            <th>Ciphertext (disimpan di DB)</th>
            <th>Kunci</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php
                    // decrypt plaintext dari ciphertext menggunakan kunci
                    $decrypted = xorDecryptFromBase64($row['ciphertext'], $row['kunci']);
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($decrypted); ?></td>
                    <td><?php echo htmlspecialchars($row['ciphertext']); ?></td>
                    <td><?php echo htmlspecialchars($row['kunci']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">Belum ada data. Silakan tambah data baru.</td>
            </tr>
        <?php endif; ?>

    </table>

</body>
</html>
