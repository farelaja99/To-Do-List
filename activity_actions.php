<?php
include 'db.php';
$aksi = $_REQUEST['aksi'] ?? '';
$tugas_id = intval($_REQUEST['tugas_id'] ?? 0);

if ($aksi == 'tambah') {
    $nama = $_POST['nama'];
    $stmt = $conn->prepare("INSERT INTO activities (tugas_id, nama_kegiatan) VALUES (?, ?)");
    $stmt->bind_param("is",$tugas_id,$nama);
    $stmt->execute();
}

if ($aksi == 'hapus') {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM activities WHERE id=$id");
}

if ($aksi == 'selesai') {
    $id = intval($_GET['id']);
    $conn->query("UPDATE activities SET status=1 WHERE id=$id");
}

header("Location: detail.php?id=".$tugas_id);
exit;
?>
