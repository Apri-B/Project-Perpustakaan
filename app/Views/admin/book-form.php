<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$errors = $errors ?? [];
$isEdit = $book !== null;
$value = fn (string $field, $default = '') => old($field, $book[$field] ?? $default, false);
$input = 'mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 font-normal focus:border-zinc-500 focus:outline-none';
?>
<div class="mx-auto max-w-[1100px] px-5 py-8 md:px-8">
  <a href="<?= site_url('admin/buku') ?>" class="text-sm text-zinc-500 hover:text-zinc-900">&larr; Kembali ke Kelola Buku</a>
  <h1 class="mt-3 text-2xl font-semibold tracking-tight"><?= $isEdit ? 'Ubah Buku' : 'Tambah Buku' ?></h1>
  <p class="mt-1 text-sm text-zinc-500"><?= $isEdit ? 'Perbarui informasi buku.' : 'Lengkapi data buku baru.' ?></p>

  <?php if (session('error')): ?><p class="mt-5 rounded-md bg-red-50 p-3 text-sm text-red-700"><?= esc(session('error')) ?></p><?php endif ?>
  <?php if ($errors): ?><div class="mt-5 rounded-md bg-red-50 p-3 text-sm text-red-700"><p class="font-medium">Periksa kembali isian Anda:</p><ul class="mt-1 list-disc pl-5"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div><?php endif ?>

  <form method="post" enctype="multipart/form-data" action="<?= site_url($isEdit ? 'admin/buku/' . $book['id'] . '/update' : 'admin/buku') ?>" class="mt-5 grid gap-4 rounded-lg border border-zinc-200 p-5 text-sm font-medium md:grid-cols-2">
    <?= csrf_field() ?>
    <label class="md:col-span-2">Judul buku<input name="judul" required maxlength="200" value="<?= esc($value('judul'), 'attr') ?>" class="<?= $input ?>"></label>
    <label>Penulis<input name="penulis" required maxlength="150" value="<?= esc($value('penulis'), 'attr') ?>" class="<?= $input ?>"></label>
    <label>Kategori<select name="category_id" required class="<?= $input ?>">
      <option value="">Pilih kategori</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= $category['id'] ?>" <?= (string) $value('category_id') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['nama']) ?></option>
      <?php endforeach ?>
    </select></label>
    <label>ISBN<input name="isbn" maxlength="20" value="<?= esc($value('isbn'), 'attr') ?>" class="<?= $input ?>"></label>
    <label>Tahun terbit<input type="number" name="tahun" min="0" max="2155" value="<?= esc($value('tahun'), 'attr') ?>" class="<?= $input ?>"></label>
    <label>Stok total<input type="number" name="stok_total" min="0" required value="<?= esc($value('stok_total', 0), 'attr') ?>" class="<?= $input ?>">
      <?php if ($isEdit): ?><span class="mt-1 block text-xs font-normal text-zinc-500">Stok tersedia dihitung otomatis dari jumlah buku yang sedang dipinjam.</span><?php endif ?>
    </label>
    <div class="rounded-lg border border-zinc-200 p-4 md:col-span-2">
      <?php if ($isEdit && ! empty($book['cover'])): ?>
        <p class="mb-2 font-medium">Cover saat ini</p>
        <img id="cover-preview" src="<?= esc(base_url('covers/' . rawurlencode(basename($book['cover']))), 'attr') ?>" alt="Cover <?= esc($book['judul'], 'attr') ?>" class="mb-4 h-48 rounded border border-zinc-200 object-contain">
      <?php else: ?>
        <img id="cover-preview" alt="Pratinjau cover buku" class="mb-4 hidden h-48 rounded border border-zinc-200 object-contain">
      <?php endif ?>
      <label for="cover-file" class="block font-medium"><?= $isEdit ? 'Ganti cover (opsional)' : 'Pilih file cover (opsional)' ?></label>
      <input id="cover-file" type="file" name="cover_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 font-normal">
      <p class="mt-2 text-xs font-normal text-zinc-500">Pilih file JPG, PNG, atau WEBP maksimal 5 MB. Admin mencari dan mengunduh gambar sendiri terlebih dahulu. Jika cover lama tidak diganti, cover tersebut tetap digunakan.</p>
    </div>
    <label class="md:col-span-2">Sinopsis<textarea name="sinopsis" rows="5" class="<?= $input ?>"><?= esc($value('sinopsis')) ?></textarea></label>
    <div class="flex gap-3 md:col-span-2">
      <button class="rounded-md bg-zinc-900 px-4 py-2 text-white"><?= $isEdit ? 'Simpan perubahan' : 'Simpan buku' ?></button>
      <a href="<?= site_url('admin/buku') ?>" class="rounded-md border border-zinc-300 px-4 py-2">Batal</a>
    </div>
  </form>
</div>
<script>
  (() => {
    const fileInput = document.getElementById('cover-file');
    const preview = document.getElementById('cover-preview');
    let previewUrl = null;

    fileInput.addEventListener('change', () => {
      const file = fileInput.files[0];
      if (!file) {
        return;
      }

      if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
      }

      previewUrl = URL.createObjectURL(file);
      preview.src = previewUrl;
      preview.classList.remove('hidden');
    });
  })();
</script>
<?= $this->endSection() ?>
