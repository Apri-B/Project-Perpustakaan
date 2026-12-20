<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1500px] px-5 py-8 md:px-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Laporan Bulanan</h1>
    <p class="mt-1 text-sm text-zinc-500">Ringkasan aktivitas peminjaman per bulan.</p>
  </div>

  <form method="get" class="mt-5 flex flex-wrap items-end gap-3 rounded-lg border border-zinc-200 bg-zinc-50 p-4">
    <label class="text-xs font-medium text-zinc-600">Bulan
      <input type="month" name="bulan" value="<?= esc($month, 'attr') ?>" required class="mt-1 block rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
    </label>
    <button class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Tampilkan</button>
    <a href="<?= site_url('admin/laporan/excel') . '?bulan=' . rawurlencode($month) ?>" class="rounded-md border border-zinc-300 bg-white px-4 py-2 text-sm hover:bg-zinc-100">Unduh Excel</a>
    <a href="<?= site_url('admin/laporan/pdf') . '?bulan=' . rawurlencode($month) ?>" class="rounded-md border border-zinc-300 bg-white px-4 py-2 text-sm hover:bg-zinc-100">Unduh PDF</a>
  </form>

  <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ([
        ['Total pinjaman', $summary['pinjaman']],
        ['Dikembalikan', $summary['pengembalian']],
        ['Masih dipinjam', $summary['aktif']],
        ['Terlambat', $summary['terlambat']],
    ] as [$label, $value]): ?>
      <div class="rounded-lg border border-zinc-200 p-5">
        <p class="text-sm text-zinc-500"><?= esc($label) ?></p>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= esc(number_format($value, 0, ',', '.')) ?></p>
      </div>
    <?php endforeach ?>
  </div>

  <section class="mt-7">
    <h2 class="mb-3 font-semibold">Peminjaman per kategori</h2>
    <div class="overflow-x-auto rounded-lg border border-zinc-200">
      <table class="w-full min-w-[500px] text-left text-xs">
        <thead class="bg-zinc-50 text-zinc-500">
          <tr>
            <th class="px-3 py-3 font-medium">Kategori</th>
            <th class="px-3 py-3 font-medium">Jumlah pinjaman</th>
            <th class="px-3 py-3 font-medium">Persentase</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
          <?php foreach ($categories as $category): ?>
            <tr>
              <td class="px-3 py-2.5 font-medium"><?= esc($category['nama']) ?></td>
              <td class="px-3 py-2.5"><?= esc($category['jumlah']) ?></td>
              <td class="px-3 py-2.5"><?= esc($category['persentase']) ?>%</td>
            </tr>
          <?php endforeach ?>
          <?php if (! $categories): ?><tr><td colspan="3" class="px-3 py-8 text-center text-zinc-500">Belum ada data untuk bulan ini.</td></tr><?php endif ?>
        </tbody>
      </table>
    </div>
  </section>
  <p class="mt-3 text-xs text-zinc-500">Total denda tercatat bulan ini: Rp<?= number_format($summary['denda'], 0, ',', '.') ?>.</p>
</div>
<?= $this->endSection() ?>
