<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #202124; }
    h1 { font-size: 18px; margin: 0 0 4px; }
    p { margin: 3px 0; }
    .summary { margin: 14px 0; width: 100%; }
    .summary td { border: 1px solid #ddd; padding: 7px; }
    table.transactions { border-collapse: collapse; width: 100%; }
    .transactions th, .transactions td { border: 1px solid #ddd; padding: 6px; text-align: left; }
    .transactions th { background: #f4f4f5; }
  </style>
</head>
<body>
  <h1>Laporan Perpustakaan</h1>
  <p>Bulan: <?= esc($month) ?></p>
  <table class="summary">
    <tr>
      <td>Peminjaman<br><strong><?= esc($summary['pinjaman']) ?></strong></td>
      <td>Pengembalian<br><strong><?= esc($summary['pengembalian']) ?></strong></td>
      <td>Total denda tercatat<br><strong>Rp<?= number_format($summary['denda'], 0, ',', '.') ?></strong></td>
    </tr>
  </table>
  <table class="transactions">
    <thead>
      <tr>
        <th>Anggota</th>
        <th>Email</th>
        <th>Buku</th>
        <th>Tgl. Pinjam</th>
        <th>Jatuh Tempo</th>
        <th>Tgl. Kembali</th>
        <th>Denda</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($loans as $loan): ?>
        <tr>
          <td><?= esc($loan['nama_anggota']) ?></td>
          <td><?= esc($loan['email']) ?></td>
          <td><?= esc($loan['judul']) ?></td>
          <td><?= esc($loan['tgl_pinjam']) ?></td>
          <td><?= esc($loan['jatuh_tempo']) ?></td>
          <td><?= esc($loan['tgl_kembali'] ?? 'Belum kembali') ?></td>
          <td>Rp<?= number_format((int) $loan['denda'], 0, ',', '.') ?></td>
        </tr>
      <?php endforeach ?>
      <?php if (! $loans): ?><tr><td colspan="7">Tidak ada transaksi pada bulan ini.</td></tr><?php endif ?>
    </tbody>
  </table>
</body>
</html>
