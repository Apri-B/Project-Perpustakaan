<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>
<div class="w-full max-w-[420px] rounded-2xl border border-zinc-200 bg-white p-8 text-sm">
  <a href="<?= site_url('/') ?>" class="flex items-center gap-2 text-base font-semibold"><span class="flex size-7 items-center justify-center rounded-md bg-zinc-900 text-sm text-white">P</span>Perpustakaan Digital</a>
  <h1 class="mt-5 text-3xl font-bold">Masuk</h1>
  <p class="text-zinc-500">Gunakan akun anggota atau admin.</p>
  <?php if (session('sukses')): ?><p class="mt-5 rounded-lg bg-green-50 p-3 text-green-800"><?= esc(session('sukses')) ?></p><?php endif ?>
  <?php if (session('gagal')): ?><p class="mt-5 rounded-lg bg-red-50 p-3 text-red-700"><?= esc(session('gagal')) ?></p><?php endif ?>
  <form method="post" action="<?= site_url('login') ?>" class="mt-5 space-y-5">
    <?= csrf_field() ?>
    <label class="block font-medium">Email<input type="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" required class="mt-1 block w-full rounded-lg border border-zinc-300 px-3 py-2"></label>
    <label class="block font-medium">Password<input type="password" name="password" required class="mt-1 block w-full rounded-lg border border-zinc-300 px-3 py-2"></label>
    <button class="w-full rounded-lg bg-zinc-900 py-2 text-white">Masuk</button>
  </form>
  <p class="mt-5 text-center text-zinc-500">Belum punya akun? <a href="<?= site_url('daftar') ?>" class="font-semibold text-zinc-900">Daftar</a></p>
  <div class="mt-5 rounded-lg bg-zinc-100 p-3"><p class="font-semibold text-zinc-500">Akun demo</p><p>admin@perpus.test / password</p><p>anggota@perpus.test / password</p></div>
</div>
<?= $this->endSection() ?>
