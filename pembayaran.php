
<?php
require 'config.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = (int)($_POST['siswa_id'] ?? 0);
    $jumlah = filter_var(
        $_POST['jumlah'] ?? '',
        FILTER_VALIDATE_INT
    );
    $tanggal = $_POST['tanggal'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    $cek = $pdo->prepare("SELECT id FROM siswa WHERE id=?");
    $cek->execute([$siswa_id]);

    if (
        $cek->fetch() &&
        $jumlah !== false &&
        $jumlah > 0 &&
        DateTime::createFromFormat('Y-m-d', $tanggal) &&
        DateTime::createFromFormat('Y-m-d', $tanggal)->format('Y-m-d') === $tanggal
    ) {
        $stmt = $pdo->prepare("
            INSERT INTO pembayaran
            (siswa_id,tanggal,jumlah,keterangan)
            VALUES (?,?,?,?)
        ");

        $stmt->execute([
            $siswa_id,
            $tanggal,
            $jumlah,
            $keterangan
        ]);

        $pesan = "Pembayaran berhasil disimpan!";
    } else {
        $pesan = "Data pembayaran tidak valid.";
    }
}

$siswa = $pdo->query(
    "SELECT * FROM siswa ORDER BY nama"
)->fetchAll(PDO::FETCH_ASSOC);

$data = $pdo->query("
    SELECT pembayaran.*, siswa.nama, siswa.kelas
    FROM pembayaran
    JOIN siswa ON siswa.id = pembayaran.siswa_id
    ORDER BY pembayaran.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Kas</title>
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
    <h1>Pembayaran Uang Kas</h1>

    <?php if ($pesan): ?>
        <p class="pesan"><?= e($pesan) ?></p>
    <?php endif; ?>

    <div class="card">
        <h2>Input Pembayaran</h2>

        <?php if (count($siswa) > 0): ?>
        <form method="POST">
            <label>Nama Siswa</label>
            <select name="siswa_id" required>
                <option value="">Pilih Siswa</option>
                <?php foreach ($siswa as $s): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= e($s['nama']) ?> - <?= e($s['kelas']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Tanggal Pembayaran</label>
            <input type="date" name="tanggal"
                   value="<?= date('Y-m-d') ?>" required>

            <label>Jumlah Pembayaran (Rp)</label>
            <input type="number" name="jumlah"
                   min="1" step="1" required>

            <label>Keterangan</label>
            <input type="text" name="keterangan"
                   placeholder="Contoh: Kas minggu pertama">

            <button type="submit">Simpan Pembayaran</button>
        </form>
        <?php else: ?>
            <p>Tambahkan data siswa terlebih dahulu.</p>
        <?php endif; ?>
    </div>

    <h2>Riwayat Pembayaran</h2>

    <table>
        <tr>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>

        <?php foreach ($data as $p): ?>
        <tr>
            <td><?= e($p['nama']) ?></td>
            <td><?= e($p['kelas']) ?></td>
            <td><?= e($p['tanggal']) ?></td>
            <td>Rp <?= number_format($p['jumlah'],0,',','.') ?></td>
            <td><?= e($p['keterangan']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
