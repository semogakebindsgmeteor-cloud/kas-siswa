
<?php
require 'config.php';

$total = $pdo->query("
    SELECT COALESCE(SUM(jumlah),0)
    FROM pembayaran
")->fetchColumn();

$data = $pdo->query("
    SELECT siswa.nis, siswa.nama, siswa.kelas,
           COUNT(pembayaran.id) AS transaksi,
           COALESCE(SUM(pembayaran.jumlah),0) AS total_bayar
    FROM siswa
    LEFT JOIN pembayaran
        ON siswa.id = pembayaran.siswa_id
    GROUP BY siswa.id, siswa.nis, siswa.nama, siswa.kelas
    ORDER BY siswa.nama
")->fetchAll(PDO::FETCH_ASSOC);

$riwayat = $pdo->query("
    SELECT pembayaran.*, siswa.nama
    FROM pembayaran
    JOIN siswa ON siswa.id = pembayaran.siswa_id
    ORDER BY pembayaran.tanggal DESC, pembayaran.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kas</title>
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
    <h1>Laporan Uang Kas Siswa</h1>

    <div class="card">
        <h3>Total Uang Kas Terkumpul</h3>
        <h1>Rp <?= number_format($total,0,',','.') ?></h1>
    </div>

    <button onclick="window.print()">Cetak Laporan</button>

    <h2>Rekap Pembayaran Per Siswa</h2>
    <table>
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Transaksi</th>
            <th>Total Pembayaran</th>
        </tr>

        <?php foreach ($data as $s): ?>
        <tr>
            <td><?= e($s['nis']) ?></td>
            <td><?= e($s['nama']) ?></td>
            <td><?= e($s['kelas']) ?></td>
            <td><?= $s['transaksi'] ?></td>
            <td>
                Rp <?= number_format($s['total_bayar'],0,',','.') ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Riwayat Seluruh Pembayaran</h2>
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Nama Siswa</th>
            <th>Keterangan</th>
            <th>Jumlah</th>
        </tr>

        <?php foreach ($riwayat as $r): ?>
        <tr>
            <td><?= e($r['tanggal']) ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['keterangan']) ?></td>
            <td>Rp <?= number_format($r['jumlah'],0,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
