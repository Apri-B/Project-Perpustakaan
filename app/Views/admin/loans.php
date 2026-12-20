<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1500px] px-5 py-8 md:px-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Kelola Peminjaman</h1>
    <p class="mt-1 text-sm text-zinc-500">Pantau dan tandai pengembalian buku.</p>
  </div>

  <?php if ($success): ?><p class="mt-4 rounded-md bg-green-50 px-3 py-2.5 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-4 rounded-md bg-red-50 px-3 py-2.5 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>

  <form method="get" class="mt-5 grid gap-3 rounded-lg border border-zinc-200 bg-zinc-50 p-4 sm:grid-cols-2 lg:grid-cols-[200px_minmax(250px,1fr)_auto]">
    <label class="text-xs font-medium text-zinc-600">Status
      <select name="status" class="mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
        <option value="semua" <?= $status === 'semua' ? 'selected' : '' ?>>Semua status</option>
        <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Belum kembali</option>
        <option value="kembali" <?= $status === 'kembali' ? 'selected' : '' ?>>Sudah kembali</option>
      </select>
    </label>
    <label class="text-xs font-medium text-zinc-600">Cari
      <input name="q" value="<?= esc($search, 'attr') ?>" placeholder="Nama anggota atau judul buku" class="mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
    </label>
    <button class="self-end rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Terapkan</button>
  </form>

  <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200">
    <table class="w-full min-w-[850px] text-left text-xs">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-3 py-3 font-medium">Anggota</th>
          <th class="px-3 py-3 font-medium">Buku</th>
          <th class="px-3 py-3 font-medium">Tgl pinjam</th>
          <th class="px-3 py-3 font-medium">Jatuh tempo</th>
          <th class="px-3 py-3 font-medium">Status</th>
          <th class="px-3 py-3 font-medium">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($loans as $loan): ?>
          <tr>
            <td class="px-3 py-2.5 font-medium"><?= esc($loan['nama_anggota']) ?></td>
            <td class="px-3 py-2.5"><?= esc($loan['judul']) ?></td>
            <td class="px-3 py-2.5"><?= esc(date('d M Y', strtotime($loan['tgl_pinjam']))) ?></td>
            <td class="px-3 py-2.5"><?= esc(date('d M Y', strtotime($loan['jatuh_tempo']))) ?></td>
            <td class="px-3 py-2.5">
              <?php if ($loan['tgl_kembali'] !== null): ?>
                <span class="rounded-full bg-green-50 px-2 py-1 text-[11px] text-green-700">Dikembalikan</span>
              <?php elseif ($loan['hari_terlambat'] > 0): ?>
                <span class="rounded-full bg-red-50 px-2 py-1 text-[11px] text-red-700">Terlambat</span>
              <?php else: ?>
                <span class="rounded-full bg-zinc-100 px-2 py-1 text-[11px] text-zinc-700">Dipinjam</span>
              <?php endif ?>
              <?php if ((int) $loan['denda_tampil'] > 0): ?><span class="ml-1 text-zinc-500">Rp<?= number_format($loan['denda_tampil'], 0, ',', '.') ?></span><?php endif ?>
            </td>
            <td class="px-3 py-2.5">
              <?php if ($loan['tgl_kembali'] === null): ?>
                <form method="post" action="<?= site_url('admin/peminjaman/' . $loan['id'] . '/kembalikan') ?>"
                  data-confirm-title="Konfirmasi pengembalian"
                  data-confirm-label="Kembalikan"
                  data-confirm-message="<?= esc('Catat pengembalian buku ' . $loan['judul'] . ' dari ' . $loan['nama_anggota'] . '? Denda yang berlaku akan dicatat.', 'attr') ?>">
                  <?= csrf_field() ?>
                  <button class="rounded-md bg-zinc-900 px-3 py-1.5 font-medium text-white hover:bg-zinc-700">Tandai kembali</button>
                </form>
              <?php else: ?>
                <span class="text-zinc-400">—</span>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $loans): ?><tr><td colspan="6" class="px-3 py-10 text-center text-zinc-500">Peminjaman tidak ditemukan.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <p class="mt-3 text-xs text-zinc-500">Menampilkan <?= count($loans) ?> dari <?= count($loans) ?> peminjaman.</p>
</div>
<?= $this->endSection() ?>
