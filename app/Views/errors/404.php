<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="px-6 py-32 text-center">
  <p class="text-8xl font-bold text-zinc-300">404</p>
  <h1 class="mt-4 text-2xl font-semibold">Halaman tidak ditemukan</h1>
  <p class="my-3 text-sm text-zinc-500">Alamat yang Anda tuju tidak ada atau sudah dipindahkan.</p>
  <a href="<?= site_url('/') ?>" class="inline-block rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>
