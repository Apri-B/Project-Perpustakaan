<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1248px] px-6 py-10">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-sm font-semibold text-zinc-500">ADMIN / BUKU</p>
      <h1 class="mt-1 text-3xl font-bold">Kelola Buku</h1>
      <p class="mt-2 text-sm text-zinc-500">Koleksi buku yang tersedia di katalog pengguna.</p>
    </div>
    <a href="<?= site_url('admin/buku/tambah') ?>" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Tambah buku</a>
  </div>

  <?php if ($success): ?><p class="mt-5 rounded-lg bg-green-50 p-3 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-5 rounded-lg bg-red-50 p-3 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>

  <div class="mt-6 overflow-x-auto rounded-xl border border-zinc-200">
    <table class="w-full min-w-[850px] text-left text-sm">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-4 py-3 font-medium">Judul</th>
          <th class="px-4 py-3 font-medium">Penulis</th>
          <th class="px-4 py-3 font-medium">Kategori</th>
          <th class="px-4 py-3 font-medium">Stok</th>
          <th class="px-4 py-3 font-medium">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($books as $book): ?>
          <tr>
            <td class="px-4 py-3 font-medium"><?= esc($book['judul']) ?></td>
            <td class="px-4 py-3"><?= esc($book['penulis']) ?></td>
            <td class="px-4 py-3"><?= esc($book['kategori']) ?></td>
            <td class="px-4 py-3"><?= esc($book['stok_tersedia']) ?> / <?= esc($book['stok_total']) ?></td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <a class="font-medium underline" href="<?= site_url('admin/buku/' . $book['id'] . '/edit') ?>">Ubah</a>
                <form method="post" action="<?= site_url('admin/buku/' . $book['id'] . '/hapus') ?>" onsubmit="return confirm('Hapus buku ini?')">
                  <?= csrf_field() ?>
                  <button class="font-medium text-red-700 underline">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $books): ?><tr><td colspan="5" class="px-4 py-10 text-center text-zinc-500">Belum ada data buku.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
