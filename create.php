<?php
require 'config.php';
require 'functions.php';

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plaintext = $_POST['plaintext'] ?? '';
    $kunci     = $_POST['kunci'] ?? '';

    // Validasi sederhana
    if ($plaintext === '' || $kunci === '') {
        $error = "Plaintext dan kunci tidak boleh kosong.";
    } else {
        // Enkripsi plaintext dengan XOR (disimpan sebagai base64)
        $ciphertext = xorEncryptToBase64($plaintext, $kunci);

        // Simpan ke database
        $sql = "INSERT INTO pesan_terenkripsi (plaintext, ciphertext, kunci) 
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $plaintext, $ciphertext, $kunci);
        $sukses = mysqli_stmt_execute($stmt);

        if ($sukses) {
            // Kembali ke index setelah sukses
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data - Kriptografi XOR</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; }
        textarea, input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button, a {
            margin-top: 15px;
            display: inline-block;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
        }
        button:hover {
            background-color: #45a049;
        }
        .back-link {
            background-color: #ccc;
            color: #000;
            margin-left: 5px;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <h1>Tambah Data Baru (Enkripsi XOR)</h1>

    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="plaintext">Plaintext:</label>
        <textarea name="plaintext" id="plaintext" rows="4" required></textarea>

        <label for="kunci">Kunci XOR:</label>
        <input type="text" name="kunci" id="kunci" required>

        <button type="submit">Simpan</button>
        <a href="index.php" class="back-link">Kembali</a>
    </form>

</body>
</html>
