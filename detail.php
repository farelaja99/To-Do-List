<?php
include 'db.php';
$id = intval($_GET['id']);
$tugas = $conn->query("SELECT * FROM tasks WHERE id=$id")->fetch_assoc();
$activities = $conn->query("SELECT * FROM activities WHERE tugas_id=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Tugas</title>
<style>
body{font-family:Arial;margin:40px auto;width:700px;}
h1 a{font-size:16px;margin-left:10px;text-decoration:none;}
form{margin-bottom:20px;}
button,a{padding:5px 10px;border:none;border-radius:5px;text-decoration:none;}
a.del{background:#dc2626;color:#fff;}
a.edit{background:#3b82f6;color:#fff;}
</style>
</head>
<body>
<h1>📝 <?= htmlspecialchars($tugas['nama_tugas']) ?> <a href="index.php">← Kembali</a></h1>

<form action="activity_actions.php" method="POST">
    <input type="hidden" name="tugas_id" value="<?= $id ?>">
    <input type="text" name="nama" placeholder="Nama kegiatan" required>
    <button type="submit" name="aksi" value="tambah">Tambah Kegiatan</button>
</form>

<table>
<tr><th>Kegiatan</th><th>Status</th><th>Aksi</th></tr>
<?php while($a=$activities->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($a['nama_kegiatan']) ?></td>
<td><?= $a['status'] ? '✅' : '⏳' ?></td>
<td>
  <a class="edit" href="activity_actions.php?aksi=selesai&id=<?= $a['id'] ?>&tugas_id=<?= $id ?>">Selesai</a>
  <a class="del" href="activity_actions.php?aksi=hapus&id=<?= $a['id'] ?>&tugas_id=<?= $id ?>" onclick="return confirm('Hapus kegiatan ini?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
