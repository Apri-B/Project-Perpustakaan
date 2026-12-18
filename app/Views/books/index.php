<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/** @var string $q */
/** @var string $kategori */
/** @var string $status */
/** @var string $urut */
/** @var array<int, array{id: int, nama: string}> $daftarKategori */
/** @var array<int, array<string, mixed>> $buku */
/** @var int $total */
/** @var int $halaman */
/** @var int $jumlahHalaman */
$input = 'mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 font-normal';
?>
<div class="mx-auto max-w-[1248px] px-6 py-10">
  <h1 class="text-3xl font-bold">Katalog Buku</h1>
  <p class="text-sm text-zinc-500">Cari berdasarkan judul, penulis, atau ISBN, lalu saring menurut kategori dan status.</p>
  <form method="get" class="mt-5 grid items-end gap-4 rounded-xl border border-zinc-200 bg-zinc-50 p-5 text-sm font-medium md:grid-cols-[2fr_1fr_1fr_1fr_auto]">
    <label>Cari<input name="q" value="<?= esc($q, 'attr') ?>" placeholder="Judul, penulis, atau ISBN" class="<?= $input ?>"></label>
    <label>Kategori<select name="kategori" class="<?= $input ?>">
      <option value="">Semua kategori</option>
      <?php foreach ($daftarKategori as $k): ?>
        <option value="<?= $k['id'] ?>" <?= (string) $k['id'] === $kategori ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
      <?php endforeach ?>
    </select></label>
    <label>Status<select name="status" class="<?= $input ?>">
      <option value="">Semua status</option>
      <option value="tersedia" <?= $status === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
      <option value="habis" <?= $status === 'habis' ? 'selected' : '' ?>>Habis</option>
    </select></label>
    <label>Urutkan<select name="urut" class="<?= $input ?>">
      <option value="">Terbaru</option>
      <option value="judul" <?= $urut === 'judul' ? 'selected' : '' ?>>Judul A-Z</option>
      <option value="terlama" <?= $urut === 'terlama' ? 'selected' : '' ?>>Terlama</option>
    </select></label>
    <div class="flex gap-3">
      <button class="rounded-md bg-zinc-900 px-4 py-2 text-white">Terapkan</button>
      <a href="<?= site_url('katalog') ?>" class="rounded-md border border-zinc-300 bg-white px-4 py-2">Reset</a>
    </div>
  </form>
  <p class="my-5 text-sm text-zinc-500">Menampilkan <?= count($buku) ?> dari <?= $total ?> buku</p>
  <?php if (! $buku): ?><p>Tidak ada buku yang cocok. Tekan Reset.</p><?php endif ?>
  <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-x-12">
    <?php foreach ($buku as $b): ?><?= view('partials/book_card', ['b' => $b]) ?><?php endforeach ?>
  </div>
  <nav class="mt-10 flex justify-center gap-2 text-sm">
    <?php $link = static fn ($p) => site_url('katalog') . '?' . http_build_query([
        'q' => $q,
        'kategori' => $kategori,
        'status' => $status,
        'urut' => $urut,
        'page' => $p,
    ]); ?>
    <a href="<?= esc($link(max(1, $halaman - 1)), 'attr') ?>" class="rounded-md border border-zinc-300 px-3 py-2">‹</a>
    <?php for ($p = 1; $p <= $jumlahHalaman; $p++): ?>
      <a href="<?= esc($link($p), 'attr') ?>" class="rounded-md border px-3 py-2 <?= $p === $halaman ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-300' ?>"><?= $p ?></a>
    <?php endfor ?>
    <a href="<?= esc($link(min($jumlahHalaman, $halaman + 1)), 'attr') ?>" class="rounded-md border border-zinc-300 px-3 py-2">›</a>
  </nav>
</div>
<?= $this->endSection() ?>
