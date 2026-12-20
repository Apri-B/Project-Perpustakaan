<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>
<div class="w-full max-w-[520px] rounded-2xl border border-zinc-200 bg-white p-8 text-sm">
  <a href="<?= site_url('/') ?>" class="flex items-center gap-2 text-base font-semibold"><span class="flex size-7 items-center justify-center rounded-md bg-zinc-900 text-sm text-white">P</span>Perpustakaan Digital</a>
  <h1 class="mt-5 text-3xl font-bold">Daftar Anggota</h1>
  <p class="text-zinc-500">Buat akun untuk mulai meminjam buku.</p>
  <?php if (session('gagal')): ?><p class="mt-4 rounded-lg bg-red-50 p-3 text-red-700"><?= esc(session('gagal')) ?></p><?php endif ?>
  <?php if ($errors): ?>
    <div class="mt-4 rounded-lg bg-red-50 p-3 text-red-700">
      <p class="font-semibold">Periksa kembali isian Anda:</p>
      <ul class="list-disc pl-5"><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
    </div>
  <?php endif ?>
  <form method="post" action="<?= site_url('daftar') ?>" class="mt-5 grid gap-4 sm:grid-cols-2">
    <?= csrf_field() ?>
    <?php foreach ([['nama', 'Nama lengkap', 'text'], ['email', 'Email', 'email'], ['no_hp', 'No. HP', 'tel'], ['alamat', 'Alamat', 'text'], ['password', 'Password', 'password'], ['password_confirm', 'Konfirmasi password', 'password']] as [$nama, $label, $tipe]): ?>
      <label class="block font-medium <?= $tipe === 'password' ? '' : 'sm:col-span-2' ?>"><?= $label ?>
        <input type="<?= $tipe ?>" name="<?= $nama ?>" value="<?= $tipe === 'password' ? '' : esc(old($nama, '', false), 'attr') ?>" class="mt-1 block w-full rounded-lg border px-3 py-2 font-normal <?= isset($errors[$nama]) ? 'border-red-700' : 'border-zinc-300' ?>">
        <?php if (isset($errors[$nama])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors[$nama]) ?></span><?php endif ?>
      </label>
    <?php endforeach ?>
    <button class="rounded-lg bg-zinc-900 py-2 text-white sm:col-span-2">Daftar</button>
  </form>
  <p class="mt-5 text-center text-zinc-500">Sudah punya akun? <a href="<?= site_url('login') ?>" class="font-semibold text-zinc-900">Masuk</a></p>
</div>
<?= $this->endSection() ?>
