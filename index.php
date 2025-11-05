<?php
include 'db.php';

$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>To-Do List</title>
<style>
body{font-family:Arial;margin:40px auto;width:700px;}
table{width:100%;border-collapse:collapse;}
th,td{border-bottom:1px solid #ddd;padding:8px;}
button,a{padding:6px 12px;margin:2px;text-decoration:none;border:none;border-radius:5px;}
a.btn{background:#3b82f6;color:#fff;}
a.del{background:#dc2626;color:#fff;}
a.detail{background:#16a34a;color:#fff;}
</style>
</head>
<body>
<h1>📋 Daftar Tugas Utama</h1>

<form action="actions.php" method="POST">
    <input type="text" name="nama" placeholder="Nama tugas" required>
    <select name="prioritas">
        <option value="Tinggi">Tinggi</option>
        <option value="Sedang" selected>Sedang</option>
        <option value="Rendah">Rendah</option>
    </select>
    <input type="date" name="tanggal" required>
    <button type="submit" name="aksi" value="tambah">Tambah</button>
</form>

<table>
<tr><th>Nama</th><th>Prioritas</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['nama_tugas']) ?></td>
<td><?= $row['prioritas'] ?></td>
<td><?= $row['tanggal'] ?></td>
<td><?= $row['status'] ? '✅' : '⏳' ?></td>
<td>
  <a class="detail" href="detail.php?id=<?= $row['id'] ?>">Detail</a>
  <a class="btn" href="actions.php?aksi=selesai&id=<?= $row['id'] ?>">Selesai</a>
  <a class="del" href="actions.php?aksi=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Hapus tugas ini?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
