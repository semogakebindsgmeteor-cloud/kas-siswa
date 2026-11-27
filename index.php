
<?php
require 'config.php';

$totalSiswa = $pdo->query(
    "SELECT COUNT(*) FROM siswa"
)->fetchColumn();

$totalKas = $pdo->query(
    "SELECT COALESCE(SUM(jumlah),0) FROM pembayaran"
)->fetchColumn();

$totalTransaksi = $pdo->query(
    "SELECT COUNT(*) FROM pembayaran"
)->fetchColumn();

$terbaru = $pdo->query("
    SELECT pembayaran.*, siswa.nama, siswa.kelas
    FROM pembayaran
    JOIN siswa ON siswa.id = pembayaran.siswa_id
    ORDER BY pembayaran.tanggal DESC,
    pembayaran.id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Uang Kas Siswa</title>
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
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di aplikasi uang kas siswa.</p>

    <div class="cards">
        <div class="card">
            <h3>Total Siswa</h3>
            <h2><?= $totalSiswa ?> Siswa</h2>
        </div>

        <div class="card">
            <h3>Total Uang Kas</h3>
            <h2>Rp <?= number_format($totalKas,0,',','.') ?></h2>
        </div>

        <div class="card">
            <h3>Total Transaksi</h3>
            <h2><?= $totalTransaksi ?></h2>
        </div>
    </div>

    <h2>Pembayaran Terbaru</h2>

    <table>
        <tr>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
        </tr>

        <?php foreach ($terbaru as $row): ?>
        <tr>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['kelas']) ?></td>
            <td><?= e($row['tanggal']) ?></td>
            <td>
                Rp <?= number_format($row['jumlah'],0,',','.') ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
