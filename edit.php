<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// edit.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

// Periksa apakah id ada di query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tugas tidak valid atau tidak diberikan.");
}

$id = intval($_GET['id']);

// Gunakan prepared statement untuk ambil data
$stmt = $conn->prepare("SELECT id, nama_tugas, prioritas, tanggal, status FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    $stmt->close();
    die("Tugas dengan ID {$id} tidak ditemukan.");
}

$tugas = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <style>
        body { font-family: Arial; background: #f6f7fb; margin: 50px auto; width: 650px; }
        form { background: #fff; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        input, select { padding: 8px; margin: 5px; width: 95%; }
        button { padding: 8px 16px; background: #3b82f6; color: white; border: none; border-radius: 5px; cursor: pointer; }
        a { text-decoration: none; color: #2563eb; margin-left: 10px; }
    </style>
</head>
<body>

<h1>✏️ Edit Tugas</h1>

<form action="actions.php" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($tugas['id']) ?>">
    <label>Nama Tugas:</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($tugas['nama_tugas']) ?>" required><br>

    <label>Prioritas:</label><br>
    <select name="prioritas" required>
        <option value="Tinggi" <?= $tugas['prioritas']=='Tinggi' ? 'selected' : '' ?>>Tinggi</option>
        <option value="Sedang" <?= $tugas['prioritas']=='Sedang' ? 'selected' : '' ?>>Sedang</option>
        <option value="Rendah"  <?= $tugas['prioritas']=='Rendah' ? 'selected' : '' ?>>Rendah</option>
    </select><br>

    <label>Tanggal:</label><br>
    <input type="date" name="tanggal" value="<?= htmlspecialchars($tugas['tanggal']) ?>" required><br><br>

    <button type="submit" name="aksi" value="update">Simpan Perubahan</button>
    <a href="index.php">Kembali</a>
</form>

</body>
</html>
