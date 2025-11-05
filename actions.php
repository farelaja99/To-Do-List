<?php
include 'db.php';
$aksi = $_REQUEST['aksi'] ?? '';

if ($aksi == 'tambah') {
    $nama = $_POST['nama'];
    $prioritas = $_POST['prioritas'];
    $tanggal = $_POST['tanggal'];
    $stmt = $conn->prepare("INSERT INTO tasks (nama_tugas, prioritas, tanggal) VALUES (?,?,?)");
    $stmt->bind_param("sss",$nama,$prioritas,$tanggal);
    $stmt->execute();
}

if ($aksi == 'selesai') {
    $id = intval($_GET['id']);
    $conn->query("UPDATE tasks SET status=1 WHERE id=$id");
}

if ($aksi == 'hapus') {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM tasks WHERE id=$id");
}

header("Location: index.php");
exit;
?>
