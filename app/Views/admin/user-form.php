<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$errors = $errors ?? [];
$value = static fn (string $field): string => old($field, '', false);
$input = 'mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 font-normal text-zinc-900 focus:border-zinc-500 focus:outline-none';
?>
<div class="mx-auto max-w-[900px] px-5 py-8 md:px-8">
  <a href="<?= site_url('admin/pengguna') ?>" class="text-sm text-zinc-500 hover:text-zinc-900">&larr; Kembali ke Kelola Anggota</a>
  <h1 class="mt-3 text-2xl font-semibold tracking-tight">Tambah Anggota</h1>
  <p class="mt-1 text-sm text-zinc-500">Buat akun anggota baru untuk perpustakaan.</p>

  <?php if ($error): ?><p class="mt-5 rounded-md bg-red-50 p-3 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>
  <?php if ($errors): ?>
    <div class="mt-5 rounded-md bg-red-50 p-3 text-sm text-red-700">
      <p class="font-medium">Periksa kembali isian Anda:</p>
      <ul class="mt-1 list-disc pl-5"><?php foreach ($errors as $validationError): ?><li><?= esc($validationError) ?></li><?php endforeach ?></ul>
    </div>
  <?php endif ?>

  <form method="post" action="<?= site_url('admin/pengguna') ?>" class="mt-5 grid gap-4 rounded-lg border border-zinc-200 p-5 text-sm font-medium md:grid-cols-2">
    <?= csrf_field() ?>
    <label class="md:col-span-2">Nama lengkap
      <input name="nama" type="text" required minlength="3" maxlength="100" autocomplete="name" value="<?= esc($value('nama'), 'attr') ?>" class="<?= $input ?>">
      <?php if (isset($errors['nama'])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors['nama']) ?></span><?php endif ?>
    </label>
    <label>Email
      <input name="email" type="email" required maxlength="150" autocomplete="email" value="<?= esc($value('email'), 'attr') ?>" class="<?= $input ?>">
      <?php if (isset($errors['email'])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors['email']) ?></span><?php endif ?>
    </label>
    <label>No. HP
      <input name="no_hp" type="tel" required maxlength="20" inputmode="numeric" autocomplete="tel" value="<?= esc($value('no_hp'), 'attr') ?>" class="<?= $input ?>">
      <?php if (isset($errors['no_hp'])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors['no_hp']) ?></span><?php endif ?>
    </label>
    <label class="md:col-span-2">Alamat
      <textarea name="alamat" required rows="3" autocomplete="street-address" class="<?= $input ?>"><?= esc($value('alamat')) ?></textarea>
      <?php if (isset($errors['alamat'])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors['alamat']) ?></span><?php endif ?>
    </label>
    <label>Password
      <input name="password" type="password" required minlength="8" autocomplete="new-password" class="<?= $input ?>">
      <?php if (isset($errors['password'])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors['password']) ?></span><?php endif ?>
    </label>
    <label>Konfirmasi password
      <input name="password_confirm" type="password" required minlength="8" autocomplete="new-password" class="<?= $input ?>">
      <?php if (isset($errors['password_confirm'])): ?><span class="text-xs font-normal text-red-700"><?= esc($errors['password_confirm']) ?></span><?php endif ?>
    </label>
    <div class="flex gap-2 md:col-span-2">
      <button class="rounded-md bg-zinc-900 px-4 py-2 font-medium text-white hover:bg-zinc-700">Simpan Anggota</button>
      <a href="<?= site_url('admin/pengguna') ?>" class="rounded-md border border-zinc-300 px-4 py-2 font-medium hover:bg-zinc-50">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
