<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/** @var array<int, array<string, mixed>> $terbaru */
/** @var array<int, array<string, mixed>> $populer */
?>
<section class="bg-zinc-50">
  <div class="mx-auto grid max-w-[1248px] items-center gap-10 px-6 py-18 lg:grid-cols-[3fr_2fr]">
    <div>
      <p class="text-xs font-semibold text-zinc-500">PERPUSTAKAAN DIGITAL</p>
      <h1 class="mt-4 max-w-xl text-4xl font-bold leading-tight md:text-5xl">Temukan, pinjam, dan kembalikan buku tanpa antre.</h1>
      <p class="mt-5 max-w-xl text-lg text-zinc-600">Telusuri koleksi, cek ketersediaan stok, dan kelola peminjamanmu dari satu tempat.</p>
      <form action="<?= site_url('katalog') ?>" class="mt-5 flex gap-2">
        <input name="q" placeholder="Cari judul, penulis, atau ISBN" class="w-full max-w-[440px] rounded-md border border-zinc-300 bg-white px-4 py-3 text-sm">
        <button class="rounded-md bg-zinc-900 px-4 text-sm text-white">Cari</button>
      </form>
    </div>
    <div class="grid grid-cols-3 gap-4">
      <?php foreach (['Total buku' => '1.248', 'Anggota' => '312', 'Sedang dipinjam' => '87'] as $label => $angka): ?>
        <div class="rounded-xl border border-zinc-200 bg-white p-4">
          <p class="text-3xl font-bold"><?= $angka ?></p>
          <p class="text-sm text-zinc-500"><?= $label ?></p>
        </div>
      <?php endforeach ?>
      <div class="col-span-3 rounded-xl border border-zinc-200 bg-white p-4 text-sm">
        <p class="font-semibold">Aturan singkat</p>
        <p class="text-zinc-500">Durasi pinjam 7 hari · Maksimal 3 pinjaman aktif</p>
      </div>
    </div>
  </div>
</section>
<?php foreach (['Buku Terbaru' => $terbaru, 'Populer' => $populer] as $judul => $daftar): ?>
  <section class="mx-auto max-w-[1248px] px-6 pt-12">
    <div class="mb-6 flex items-center justify-between">
      <h2 class="text-2xl font-semibold"><?= $judul ?></h2>
      <a href="<?= site_url('katalog') ?>" class="text-sm font-medium">Lihat semua →</a>
    </div>
    <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($daftar as $b): ?><?= view('partials/book_card', ['b' => $b]) ?><?php endforeach ?>
    </div>
  </section>
<?php endforeach ?>
<?= $this->endSection() ?>
