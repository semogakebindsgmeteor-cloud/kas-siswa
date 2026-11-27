
<?php
require 'config.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');

    if ($nis !== '' && $nama !== '' && $kelas !== '') {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO siswa (nis,nama,kelas)
                 VALUES (?,?,?)"
            );
            $stmt->execute([$nis,$nama,$kelas]);
            $pesan = "Data siswa berhasil ditambahkan!";
        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan siswa. Pastikan NIS belum digunakan.";
        }
    } else {
        $pesan = "Semua data wajib diisi.";
    }
}

if (isset($_POST['hapus_id'])) {
    $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
    $stmt->execute([(int)$_POST['hapus_id']]);
    header("Location: siswa.php");
    exit;
}

$data = $pdo->query(
    "SELECT * FROM siswa ORDER BY nama ASC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>Kas Siswa</h2>
    <a href="index.php">Dashboard</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="pembayaran.php">Pembayaran</a>
    <a href="laporan.php">Laporan Kas</a>
</div>

<div class="main">
    <h1>Data Siswa</h1>

    <?php if ($pesan): ?>
        <p class="pesan"><?= e($pesan) ?></p>
    <?php endif; ?>

    <div class="card">
        <h2>Tambah Siswa</h2>
        <form method="POST">
            <label>NIS</label>
            <input type="text" name="nis" required>

            <label>Nama Siswa</label>
            <input type="text" name="nama" required>

            <label>Kelas</label>
            <input type="text" name="kelas" required>

            <button type="submit">Simpan Siswa</button>
        </form>
    </div>

    <h2>Daftar Siswa</h2>

    <table>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; foreach ($data as $s): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($s['nis']) ?></td>
            <td><?= e($s['nama']) ?></td>
            <td><?= e($s['kelas']) ?></td>
            <td>
                <form method="POST"
                      onsubmit="return confirm('Hapus siswa ini? Semua riwayat pembayarannya juga akan terhapus.');">
                    <input type="hidden" name="hapus_id"
                           value="<?= $s['id'] ?>">
                    <button class="hapus" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
