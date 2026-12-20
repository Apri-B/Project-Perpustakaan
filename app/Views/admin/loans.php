<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1248px] px-6 py-10">
  <div>
    <p class="text-sm font-semibold text-zinc-500">ADMIN / TRANSAKSI</p>
    <h1 class="mt-1 text-3xl font-bold">Peminjaman dan Pengembalian</h1>
    <p class="mt-2 text-sm text-zinc-500">Denda keterlambatan Rp1.500 per hari, dihitung mulai sehari setelah jatuh tempo.</p>
  </div>

  <?php if ($success): ?><p class="mt-5 rounded-lg bg-green-50 p-3 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-5 rounded-lg bg-red-50 p-3 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>

  <form method="get" class="mt-6 flex flex-wrap items-end gap-3 text-sm">
    <label class="font-medium">Tampilkan
      <select name="status" class="mt-1 block rounded-md border border-zinc-300 px-3 py-2">
        <option value="semua" <?= $status === 'semua' ? 'selected' : '' ?>>Semua transaksi</option>
        <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Belum kembali</option>
        <option value="kembali" <?= $status === 'kembali' ? 'selected' : '' ?>>Sudah kembali</option>
      </select>
    </label>
    <button class="rounded-md bg-zinc-900 px-4 py-2 text-white">Terapkan</button>
  </form>

  <div class="mt-5 overflow-x-auto rounded-xl border border-zinc-200">
    <table class="w-full min-w-[1050px] text-left text-sm">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-4 py-3 font-medium">Anggota</th>
          <th class="px-4 py-3 font-medium">Buku</th>
          <th class="px-4 py-3 font-medium">Tgl. pinjam</th>
          <th class="px-4 py-3 font-medium">Jatuh tempo</th>
          <th class="px-4 py-3 font-medium">Tgl. kembali</th>
          <th class="px-4 py-3 font-medium">Status / Denda</th>
          <th class="px-4 py-3 font-medium">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($loans as $loan): ?>
          <tr>
            <td class="px-4 py-3"><strong><?= esc($loan['nama_anggota']) ?></strong><br><span class="text-zinc-500"><?= esc($loan['email']) ?></span></td>
            <td class="px-4 py-3"><?= esc($loan['judul']) ?></td>
            <td class="px-4 py-3"><?= esc($loan['tgl_pinjam']) ?></td>
            <td class="px-4 py-3"><?= esc($loan['jatuh_tempo']) ?></td>
            <td class="px-4 py-3"><?= esc($loan['tgl_kembali'] ?? '—') ?></td>
            <td class="px-4 py-3">
              <?php if ($loan['tgl_kembali'] === null && $loan['hari_terlambat'] > 0): ?>
                <span class="text-red-700">Terlambat <?= $loan['hari_terlambat'] ?> hari</span><br>
                <strong>Rp<?= number_format($loan['denda_tampil'], 0, ',', '.') ?></strong>
              <?php elseif ($loan['tgl_kembali'] === null): ?>
                <span class="text-zinc-600">Dipinjam</span><br>
                <strong>Rp<?= number_format($loan['denda_tampil'], 0, ',', '.') ?></strong>
              <?php else: ?>
                <span class="text-green-700">Dikembalikan</span><br>
                <strong>Rp<?= number_format($loan['denda_tampil'], 0, ',', '.') ?></strong>
              <?php endif ?>
            </td>
            <td class="px-4 py-3">
              <?php if ($loan['tgl_kembali'] === null): ?>
                <form method="post" action="<?= site_url('admin/peminjaman/' . $loan['id'] . '/kembalikan') ?>" onsubmit="return confirm('Catat pengembalian buku dan denda?')">
                  <?= csrf_field() ?>
                  <button class="rounded-md bg-zinc-900 px-3 py-2 text-xs font-medium text-white">Kembalikan</button>
                </form>
              <?php else: ?>
                <span class="text-zinc-400">Selesai</span>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $loans): ?><tr><td colspan="7" class="px-4 py-10 text-center text-zinc-500">Belum ada transaksi peminjaman.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
