<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1350px] px-5 py-8 md:px-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Kelola Kategori</h1>
    <p class="mt-1 text-sm text-zinc-500">Kelompokkan buku berdasarkan kategori.</p>
  </div>

  <?php if ($success): ?><p class="mt-4 rounded-md bg-green-50 px-3 py-2.5 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-4 rounded-md bg-red-50 px-3 py-2.5 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>
  <?php if ($errors): ?><div class="mt-4 rounded-md bg-red-50 px-3 py-2.5 text-sm text-red-700"><?php foreach ($errors as $validationError): ?><p><?= esc($validationError) ?></p><?php endforeach ?></div><?php endif ?>

  <div class="mt-5 grid items-start gap-5 lg:grid-cols-[minmax(0,1.4fr)_minmax(280px,0.8fr)]">
    <div class="overflow-x-auto rounded-lg border border-zinc-200">
      <table class="w-full min-w-[470px] text-left text-xs">
        <thead class="bg-zinc-50 text-zinc-500">
          <tr>
            <th class="px-3 py-3 font-medium">Nama</th>
            <th class="px-3 py-3 font-medium">Jumlah buku</th>
            <th class="px-3 py-3 font-medium">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
          <?php foreach ($categories as $category): ?>
            <tr>
              <td class="px-3 py-3 font-medium"><?= esc($category['nama']) ?></td>
              <td class="px-3 py-3"><?= esc($category['jumlah_buku']) ?></td>
              <td class="px-3 py-3">
                <div class="flex items-start gap-2">
                  <details class="relative">
                    <summary class="cursor-pointer list-none rounded-md border border-zinc-300 px-2.5 py-1.5 hover:bg-zinc-50">Ubah</summary>
                    <form method="post" action="<?= site_url('admin/kategori/' . $category['id'] . '/update') ?>" class="absolute right-0 z-10 mt-2 flex w-64 gap-2 rounded-lg border border-zinc-200 bg-white p-3 shadow-lg">
                      <?= csrf_field() ?>
                      <input name="nama" required maxlength="100" value="<?= esc($category['nama'], 'attr') ?>" aria-label="Nama kategori" class="min-w-0 flex-1 rounded-md border border-zinc-300 px-2 py-1.5">
                      <button class="rounded-md bg-zinc-900 px-2.5 py-1.5 text-white">Simpan</button>
                    </form>
                  </details>
                  <form method="post" action="<?= site_url('admin/kategori/' . $category['id'] . '/hapus') ?>"
                    data-confirm-danger="true"
                    data-confirm-title="<?= esc((int) $category['jumlah_buku'] > 0 ? 'Kategori tidak dapat dihapus' : 'Hapus kategori?', 'attr') ?>"
                    data-confirm-message="<?= esc((int) $category['jumlah_buku'] > 0
                      ? 'Kategori ' . $category['nama'] . ' masih digunakan oleh ' . $category['jumlah_buku'] . ' buku. Pindahkan buku ke kategori lain sebelum menghapus kategori ini.'
                      : 'Kategori ' . $category['nama'] . ' akan dihapus permanen.', 'attr') ?>"
                    data-confirm-blocked="<?= (int) $category['jumlah_buku'] > 0 ? 'true' : 'false' ?>">
                    <?= csrf_field() ?>
                    <button class="rounded-md border border-red-200 px-2.5 py-1.5 text-red-700 hover:bg-red-50">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach ?>
          <?php if (! $categories): ?><tr><td colspan="3" class="px-3 py-8 text-center text-zinc-500">Belum ada kategori.</td></tr><?php endif ?>
        </tbody>
      </table>
    </div>

    <section class="rounded-lg border border-zinc-200 p-4">
      <h2 class="font-semibold">Tambah kategori</h2>
      <form method="post" action="<?= site_url('admin/kategori') ?>" class="mt-4">
        <?= csrf_field() ?>
        <label class="block text-xs font-medium text-zinc-600">Nama kategori
          <input name="nama" required maxlength="100" value="<?= esc(old('nama', '', false), 'attr') ?>" placeholder="Contoh: Sains" class="mt-1 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm font-normal text-zinc-900">
        </label>
        <button class="mt-3 w-full rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700">Simpan</button>
      </form>
    </section>
  </div>
</div>
<?= $this->endSection() ?>
