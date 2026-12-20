<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1500px] px-5 py-8 md:px-8">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div>
      <h1 class="text-2xl font-semibold tracking-tight">Kelola Buku</h1>
      <p class="mt-1 text-sm text-zinc-500">Tambah, ubah, atau hapus koleksi buku.</p>
    </div>
    <a href="<?= site_url('admin/buku/tambah') ?>" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700">+ Tambah Buku</a>
  </div>

  <?php if ($success): ?><p class="mt-4 rounded-md bg-green-50 px-3 py-2.5 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-4 rounded-md bg-red-50 px-3 py-2.5 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>

  <form method="get" class="mt-5 grid gap-3 rounded-lg border border-zinc-200 bg-zinc-50 p-4 sm:grid-cols-2 lg:grid-cols-[minmax(200px,1fr)_190px_150px_auto]">
    <label class="text-xs font-medium text-zinc-600">Cari
      <input name="q" value="<?= esc($filters['q'], 'attr') ?>" placeholder="Judul, penulis, atau ISBN" class="mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
    </label>
    <label class="text-xs font-medium text-zinc-600">Kategori
      <select name="kategori" class="mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
        <option value="">Semua kategori</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= esc($category['id']) ?>" <?= $filters['kategori'] === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['nama']) ?></option>
        <?php endforeach ?>
      </select>
    </label>
    <label class="text-xs font-medium text-zinc-600">Stok
      <select name="stok" class="mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
        <option value="">Semua stok</option>
        <option value="tersedia" <?= $filters['stok'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
        <option value="habis" <?= $filters['stok'] === 'habis' ? 'selected' : '' ?>>Habis</option>
      </select>
    </label>
    <button class="self-end rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Terapkan</button>
  </form>

  <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200">
    <table class="w-full min-w-[800px] text-left text-xs">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-3 py-3 font-medium">Judul</th>
          <th class="px-3 py-3 font-medium">Penulis</th>
          <th class="px-3 py-3 font-medium">ISBN</th>
          <th class="px-3 py-3 font-medium">Kategori</th>
          <th class="px-3 py-3 font-medium">Stok</th>
          <th class="px-3 py-3 font-medium">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($books as $book): ?>
          <tr>
            <td class="px-3 py-2.5 font-medium"><?= esc($book['judul']) ?></td>
            <td class="px-3 py-2.5"><?= esc($book['penulis']) ?></td>
            <td class="px-3 py-2.5"><?= esc($book['isbn'] ?: '—') ?></td>
            <td class="px-3 py-2.5"><?= esc($book['kategori']) ?></td>
            <td class="px-3 py-2.5"><?= esc($book['stok_tersedia']) ?> / <?= esc($book['stok_total']) ?></td>
            <td class="px-3 py-2.5">
              <div class="flex items-center gap-2">
                <a class="rounded-md border border-zinc-300 px-2.5 py-1.5 hover:bg-zinc-50" href="<?= site_url('admin/buku/' . $book['id'] . '/edit') ?>">Ubah</a>
                <form method="post" action="<?= site_url('admin/buku/' . $book['id'] . '/hapus') ?>"
                  data-confirm-danger="true"
                  data-confirm-title="<?= esc($book['jumlah_riwayat'] > 0 ? 'Buku tidak dapat dihapus' : 'Hapus buku?', 'attr') ?>"
                  data-confirm-message="<?= esc($book['peminjaman_aktif'] > 0
                    ? 'Buku ' . $book['judul'] . ' sedang dipinjam (' . $book['peminjaman_aktif'] . ' peminjaman aktif). Buku hanya dapat dihapus setelah semua eksemplar dikembalikan.'
                    : ($book['jumlah_riwayat'] > 0
                      ? 'Buku ' . $book['judul'] . ' memiliki riwayat peminjaman sehingga tidak dapat dihapus.'
                      : 'Buku ' . $book['judul'] . ' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'), 'attr') ?>"
                  data-confirm-blocked="<?= $book['jumlah_riwayat'] > 0 ? 'true' : 'false' ?>">
                  <?= csrf_field() ?>
                  <button class="rounded-md border border-red-200 px-2.5 py-1.5 text-red-700 hover:bg-red-50">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $books): ?><tr><td colspan="6" class="px-3 py-10 text-center text-zinc-500">Buku tidak ditemukan.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <p class="mt-3 text-xs text-zinc-500">Menampilkan <?= count($books) ?> buku.</p>
</div>
<?= $this->endSection() ?>
