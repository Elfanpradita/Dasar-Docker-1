<?php
$host = getenv('DB_HOST');
$db   = getenv('DB_DATABASE');
$user = getenv('DB_USERNAME');
$pass = getenv('DB_PASSWORD');

$pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8",
    $user,
    $pass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

/* =========================
   HANDLE ACTION
========================= */
$action = $_GET['action'] ?? null;

if ($action === 'store') {
    $stmt = $pdo->prepare("INSERT INTO artikels (judul, konten) VALUES (?, ?)");
    $stmt->execute([$_POST['judul'], $_POST['konten']]);
    header("Location: /");
    exit;
}

if ($action === 'update') {
    $stmt = $pdo->prepare("UPDATE artikels SET judul=?, konten=? WHERE id=?");
    $stmt->execute([$_POST['judul'], $_POST['konten'], $_POST['id']]);
    header("Location: /");
    exit;
}

if ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM artikels WHERE id=?");
    $stmt->execute([$_GET['id']]);
    header("Location: /");
    exit;
}

/* =========================
   FETCH DATA
========================= */
$artikels = $pdo->query("SELECT * FROM artikels ORDER BY id DESC")->fetchAll();
$editData = null;

if ($action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM artikels WHERE id=?");
    $stmt->execute([$_GET['id']]);
    $editData = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Artikel</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input, textarea { width: 100%; margin-bottom: 10px; padding: 8px; }
        button { padding: 8px 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        th { background: #f4f4f4; }
        a { text-decoration: none; margin-right: 8px; }
    </style>
</head>
<body>

<h2><?= $editData ? 'Edit Artikel' : 'Tambah Artikel' ?></h2>

<form method="POST" action="?action=<?= $editData ? 'update' : 'store' ?>">
    <?php if ($editData): ?>
        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
    <?php endif; ?>

    <input type="text" name="judul" placeholder="Judul" required
        value="<?= $editData['judul'] ?? '' ?>">

    <textarea name="konten" rows="5" placeholder="Konten" required><?= $editData['konten'] ?? '' ?></textarea>

    <button type="submit">Simpan</button>
</form>

<h2>Daftar Artikel</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($artikels as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td>
            <a href="?action=edit&id=<?= $row['id'] ?>">✏ Edit</a>
            <a href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus data?')">🗑 Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
