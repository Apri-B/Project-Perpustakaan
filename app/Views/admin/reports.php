<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1248px] px-6 py-10">
  <div>
    <p class="text-sm font-semibold text-zinc-500">ADMIN / LAPORAN</p>
    <h1 class="mt-1 text-3xl font-bold">Laporan Bulanan</h1>
    <p class="mt-2 text-sm text-zinc-500">Laporan menghitung transaksi pinjam atau kembali pada bulan yang dipilih.</p>
  </div>

  <form method="get" class="mt-6 flex flex-wrap items-end gap-3 rounded-xl border border-zinc-200 bg-zinc-50 p-5 text-sm">
    <label class="font-medium">Bulan laporan
      <input type="month" name="bulan" value="<?= esc($month, 'attr') ?>" required class="mt-1 block rounded-md border border-zinc-300 bg-white px-3 py-2">
    </label>
    <button class="rounded-md bg-zinc-900 px-4 py-2 text-white">Tampilkan</button>
    <a href="<?= site_url('admin/laporan/excel') . '?bulan=' . rawurlencode($month) ?>" class="rounded-md border border-zinc-300 bg-white px-4 py-2">Unduh Excel</a>
    <a href="<?= site_url('admin/laporan/pdf') . '?bulan=' . rawurlencode($month) ?>" class="rounded-md border border-zinc-300 bg-white px-4 py-2">Unduh PDF</a>
  </form>

  <div class="mt-6 grid gap-4 sm:grid-cols-3">
    <?php foreach ([
        ['Peminjaman bulan ini', $summary['pinjaman']],
        ['Pengembalian bulan ini', $summary['pengembalian']],
        ['Total denda tercatat', 'Rp' . number_format($summary['denda'], 0, ',', '.')],
    ] as [$label, $value]): ?>
      <div class="rounded-xl border border-zinc-200 p-5">
        <p class="text-sm text-zinc-500"><?= esc($label) ?></p>
        <p class="mt-2 text-2xl font-bold"><?= esc($value) ?></p>
      </div>
    <?php endforeach ?>
  </div>

  <h2 class="mb-3 mt-8 text-xl font-semibold">Transaksi terkait <?= esc($month) ?></h2>
  <div class="overflow-x-auto rounded-xl border border-zinc-200">
    <table class="w-full min-w-[850px] text-left text-sm">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-4 py-3 font-medium">Anggota</th>
          <th class="px-4 py-3 font-medium">Buku</th>
          <th class="px-4 py-3 font-medium">Tgl. pinjam</th>
          <th class="px-4 py-3 font-medium">Jatuh tempo</th>
          <th class="px-4 py-3 font-medium">Tgl. kembali</th>
          <th class="px-4 py-3 font-medium">Denda</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($loans as $loan): ?>
          <tr>
            <td class="px-4 py-3"><?= esc($loan['nama_anggota']) ?><br><span class="text-zinc-500"><?= esc($loan['email']) ?></span></td>
            <td class="px-4 py-3"><?= esc($loan['judul']) ?></td>
            <td class="px-4 py-3"><?= esc($loan['tgl_pinjam']) ?></td>
            <td class="px-4 py-3"><?= esc($loan['jatuh_tempo']) ?></td>
            <td class="px-4 py-3"><?= esc($loan['tgl_kembali'] ?? 'Belum kembali') ?></td>
            <td class="px-4 py-3">Rp<?= number_format((int) $loan['denda'], 0, ',', '.') ?></td>
          </tr>
        <?php endforeach ?>
        <?php if (! $loans): ?><tr><td colspan="6" class="px-4 py-10 text-center text-zinc-500">Tidak ada transaksi pada bulan ini.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <p class="mt-3 text-xs text-zinc-500">Total denda dihitung dari peminjaman yang dikembalikan pada bulan terpilih.</p>
</div>
<?= $this->endSection() ?>
