<?php
require '../inc/koneksi.php';
require '../inc/help.php';

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$sql = "SELECT t.*, b.nama_barang, p.nama_pembeli FROM transaksi t
        JOIN barang b ON t.id_barang = b.id_barang
        JOIN pembeli p ON t.id_pembeli = p.id_pembeli
        WHERE 1=1";
$params = [];
if($from){
    $sql .= " AND t.tanggal >= ?";
    $params[] = $from;
}
if($to){
    $sql .= " AND t.tanggal <= ?";
    $params[] = $to;
}
$sql .= " ORDER BY t.tanggal DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$total_pendapatan = 0;
foreach($rows as $r) $total_pendapatan += $r['total_harga'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cetak Laporan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body onload="window.print()">
<div class="container">
  <h2>Laporan Transaksi</h2>
  <p>Periode: <?= $from ?: '-' ?> s/d <?= $to ?: '-' ?></p>

  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Tanggal</th><th>Pembeli</th><th>Barang</th><th>Jumlah</th><th>Total</th></tr></thead>
    <tbody>
      <?php if($rows): foreach($rows as $r): ?>
        <tr>
          <td><?= $r['id_transaksi'] ?></td>
          <td><?= $r['tanggal'] ?></td>
          <td><?= htmlspecialchars($r['nama_pembeli']) ?></td>
          <td><?= htmlspecialchars($r['nama_barang']) ?></td>
          <td><?= $r['jumlah'] ?></td>
          <td>Rp <?= number_format($r['total_harga'],2,',','.') ?></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
      <?php endif; ?>
    </tbody>
    <tfoot>
      <tr><th colspan="5">Total Pendapatan</th><th>Rp <?= number_format($total_pendapatan,2,',','.') ?></th></tr>
    </tfoot>
  </table>
  <div class="no-print">
    <a href="laporan.php" class="btn btn-secondary">Kembali</a>
  </div>
</div>
</body>
</html>
