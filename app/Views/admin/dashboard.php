<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1500px] px-5 py-8 md:px-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
    <p class="mt-1 text-sm text-zinc-500">Statistik perpustakaan hari ini.</p>
  </div>

  <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ([
        ['Total buku', number_format($books, 0, ',', '.'), 'admin/buku'],
        ['Total anggota', number_format($members, 0, ',', '.'), 'admin/pengguna'],
        ['Peminjaman aktif', number_format($activeLoans, 0, ',', '.'), 'admin/peminjaman?status=aktif'],
        ['Terlambat', number_format($lateLoans, 0, ',', '.'), 'admin/peminjaman?status=aktif'],
    ] as [$label, $value, $url]): ?>
      <a href="<?= site_url($url) ?>" class="rounded-lg border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
        <p class="text-sm text-zinc-500"><?= esc($label) ?></p>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= esc($value) ?></p>
      </a>
    <?php endforeach ?>
  </div>

  <div class="mt-8 grid gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(260px,1fr)]">
    <section>
      <div class="mb-3 flex items-center justify-between">
        <h2 class="font-semibold">Peminjaman terbaru</h2>
        <a href="<?= site_url('admin/peminjaman') ?>" class="text-xs font-medium text-zinc-600 hover:text-zinc-950">Lihat semua &rarr;</a>
      </div>
      <div class="overflow-x-auto rounded-lg border border-zinc-200">
        <table class="w-full min-w-[560px] text-left text-xs">
          <thead class="bg-zinc-50 text-zinc-500">
            <tr>
              <th class="px-3 py-2.5 font-medium">Anggota</th>
              <th class="px-3 py-2.5 font-medium">Buku</th>
              <th class="px-3 py-2.5 font-medium">Jatuh tempo</th>
              <th class="px-3 py-2.5 font-medium">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-zinc-100">
            <?php foreach ($recentLoans as $loan): ?>
              <?php $late = $loan['tgl_kembali'] === null && $loan['jatuh_tempo'] < date('Y-m-d'); ?>
              <tr>
                <td class="px-3 py-2.5 font-medium"><?= esc($loan['nama_anggota']) ?></td>
                <td class="px-3 py-2.5"><?= esc($loan['judul']) ?></td>
                <td class="px-3 py-2.5"><?= esc(date('d M Y', strtotime($loan['jatuh_tempo']))) ?></td>
                <td class="px-3 py-2.5">
                  <?php if ($loan['tgl_kembali'] !== null): ?>
                    <span class="rounded-full bg-green-50 px-2 py-1 text-[11px] text-green-700">Dikembalikan</span>
                  <?php elseif ($late): ?>
                    <span class="rounded-full bg-red-50 px-2 py-1 text-[11px] text-red-700">Terlambat</span>
                  <?php else: ?>
                    <span class="rounded-full bg-zinc-100 px-2 py-1 text-[11px] text-zinc-700">Dipinjam</span>
                  <?php endif ?>
                </td>
              </tr>
            <?php endforeach ?>
            <?php if (! $recentLoans): ?><tr><td colspan="4" class="px-3 py-8 text-center text-zinc-500">Belum ada peminjaman.</td></tr><?php endif ?>
          </tbody>
        </table>
      </div>
    </section>

    <section>
      <h2 class="mb-3 font-semibold">Buku terpopuler</h2>
      <div class="rounded-lg border border-zinc-200">
        <?php foreach ($popularBooks as $index => $book): ?>
          <div class="flex items-center justify-between gap-4 px-3 py-3 text-xs <?= $index > 0 ? 'border-t border-zinc-100' : '' ?>">
            <span class="font-medium"><?= esc($book['judul']) ?></span>
            <span class="shrink-0 text-zinc-500"><?= esc($book['jumlah_pinjam']) ?>×</span>
          </div>
        <?php endforeach ?>
        <?php if (! $popularBooks): ?><p class="px-3 py-8 text-center text-xs text-zinc-500">Belum ada data peminjaman buku.</p><?php endif ?>
      </div>
    </section>
  </div>
</div>
<?= $this->endSection() ?>
