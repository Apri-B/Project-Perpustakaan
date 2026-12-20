<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1248px] px-6 py-10">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-sm font-semibold text-zinc-500">AREA ADMIN</p>
      <h1 class="mt-1 text-3xl font-bold">Dashboard Perpustakaan</h1>
      <p class="mt-2 text-sm text-zinc-500">Ringkasan koleksi dan aktivitas peminjaman.</p>
    </div>
    <a href="<?= site_url('admin/laporan') ?>" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Lihat laporan</a>
  </div>

  <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ([
        ['Total buku', $books, 'admin/buku'],
        ['Anggota', $members, 'admin/pengguna'],
        ['Pinjaman aktif', $activeLoans, 'admin/peminjaman?status=aktif'],
        ['Terlambat', $lateLoans, 'admin/peminjaman?status=aktif'],
    ] as [$label, $value, $url]): ?>
      <a href="<?= site_url($url) ?>" class="rounded-xl border border-zinc-200 p-5 hover:bg-zinc-50">
        <p class="text-sm text-zinc-500"><?= esc($label) ?></p>
        <p class="mt-2 text-3xl font-bold"><?= esc($value) ?></p>
      </a>
    <?php endforeach ?>
  </div>

  <h2 class="mb-4 mt-10 text-xl font-semibold">Menu pengelolaan</h2>
  <div class="grid gap-4 md:grid-cols-2">
    <?php foreach ([
        ['Kelola Buku', 'Tambah, ubah, dan hapus data koleksi.', 'admin/buku'],
        ['Kelola Pengguna', 'Lihat pengguna, atur peran, dan hapus akun yang tidak memiliki riwayat.', 'admin/pengguna'],
        ['Peminjaman dan Pengembalian', 'Pantau jatuh tempo, denda, dan proses pengembalian buku.', 'admin/peminjaman'],
        ['Laporan Bulanan', 'Tinjau aktivitas dan unduh laporan Excel atau PDF.', 'admin/laporan'],
    ] as [$title, $description, $url]): ?>
      <a href="<?= site_url($url) ?>" class="rounded-xl border border-zinc-200 p-5 hover:bg-zinc-50">
        <h3 class="font-semibold"><?= esc($title) ?></h3>
        <p class="mt-1 text-sm text-zinc-500"><?= esc($description) ?></p>
      </a>
    <?php endforeach ?>
  </div>
</div>
<?= $this->endSection() ?>
