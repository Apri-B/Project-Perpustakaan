<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1248px] px-6 py-8">
  <p class="mb-6 text-sm text-zinc-500"><a href="<?= site_url('katalog') ?>">Katalog</a> / <?= esc($b['kategori']) ?> / <?= esc($b['judul']) ?></p>
  <div class="grid gap-16 md:grid-cols-[380px_1fr]">
    <img src="<?= base_url('covers/' . $b['cover']) ?>" alt="<?= esc($b['judul'], 'attr') ?>" class="aspect-[380/520] w-full rounded-xl bg-zinc-100 object-cover">
    <div>
      <span class="rounded-full bg-zinc-100 px-2 py-1 text-xs font-medium"><?= esc($b['kategori']) ?></span>
      <h1 class="mt-4 text-4xl font-bold"><?= esc($b['judul']) ?></h1>
      <p class="mt-3 text-lg text-zinc-500"><?= esc($b['penulis']) ?></p>
      <dl class="mt-5 divide-y divide-zinc-200 rounded-xl border border-zinc-200 text-sm">
        <?php foreach ([
            'ISBN' => $b['isbn'],
            'Tahun terbit' => $b['tahun'],
            'Kategori' => $b['kategori'],
            'Stok tersedia' => $b['stok'] . ' dari ' . $b['total'] . ' eksemplar',
            'Durasi pinjam' => '7 hari',
        ] as $k => $v): ?>
          <div class="grid grid-cols-[180px_1fr] px-4 py-3"><dt class="text-zinc-500"><?= $k ?></dt><dd class="font-medium"><?= esc($v) ?></dd></div>
        <?php endforeach ?>
      </dl>
      <h2 class="mt-5 font-semibold">Sinopsis</h2>
      <p class="mt-2 text-sm leading-6 text-zinc-700"><?= esc($b['sinopsis']) ?></p>
      <p class="mt-5 rounded-lg border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm">Maksimal 3 pinjaman aktif. Buku harus dikembalikan dalam 7 hari.</p>
      <div class="mt-5 flex gap-3 text-sm font-medium">
        <?php if (! session('user_id')): ?>
          <a href="<?= site_url('login') ?>" class="rounded-md bg-zinc-900 px-4 py-2 text-white">Pinjam Buku</a>
        <?php elseif ($b['stok'] > 0): ?>
          <form action="<?= site_url('member/peminjaman/pinjam/' . $b['id']) ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="rounded-md bg-zinc-900 px-4 py-2 text-white">Pinjam Buku</button>
          </form>
        <?php endif ?>
        <a href="<?= site_url('katalog') ?>" class="rounded-md border border-zinc-300 px-4 py-2">Kembali ke Katalog</a>
      </div>
    </div>
  </div>
  <h2 class="mb-6 mt-20 text-2xl font-semibold">Buku terkait</h2>
  <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($terkait as $x): ?><?= view('partials/book_card', ['b' => $x]) ?><?php endforeach ?>
  </div>
</div>
<?= $this->endSection() ?>
