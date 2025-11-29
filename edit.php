<?php
require 'config.php';
require 'functions.php';

// Ambil id dari URL
if (!isset($_GET['id'])) {
    die("ID tidak diberikan.");
}

$id = (int) $_GET['id'];

// Ambil data berdasarkan ID
$sql = "SELECT * FROM pesan_terenkripsi WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data dengan ID tersebut tidak ditemukan.");
}

// Dekripsi plaintext dari ciphertext yang ada sekarang
$plaintext_awal = xorDecryptFromBase64($data['ciphertext'], $data['kunci']);
$kunci_awal     = $data['kunci'];

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plaintext_baru = $_POST['plaintext'] ?? '';
    $kunci_baru     = $_POST['kunci'] ?? '';

    if ($plaintext_baru === '' || $kunci_baru === '') {
        $error = "Plaintext dan kunci tidak boleh kosong.";
    } else {
        // Enkripsi lagi dengan data baru
        $cipher_baru = xorEncryptToBase64($plaintext_baru, $kunci_baru);

        $sql_update = "UPDATE pesan_terenkripsi 
                       SET plaintext = ?, ciphertext = ?, kunci = ?
                       WHERE id = ?";

        $stmt_update = mysqli_prepare($koneksi, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "sssi", $plaintext_baru, $cipher_baru, $kunci_baru, $id);
        $sukses = mysqli_stmt_execute($stmt_update);

        if ($sukses) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data - Kriptografi XOR</title>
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
            background-color: #2196F3;
            color: white;
            border: none;
        }
        button:hover {
            background-color: #1976D2;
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

    <h1>Edit Data (ID: <?php echo $id; ?>)</h1>

    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="plaintext">Plaintext:</label>
        <textarea name="plaintext" id="plaintext" rows="4" required><?php 
            echo htmlspecialchars($plaintext_awal); 
        ?></textarea>

        <label for="kunci">Kunci XOR:</label>
        <input type="text" name="kunci" id="kunci" value="<?php 
            echo htmlspecialchars($kunci_awal); 
        ?>" required>

        <button type="submit">Update</button>
        <a href="index.php" class="back-link">Kembali</a>
    </form>

</body>
</html>
