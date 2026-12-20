<aside class="flex w-full shrink-0 flex-col border-b border-zinc-200 bg-zinc-50 md:min-h-screen md:w-56 md:border-b-0 md:border-r">
  <a href="<?= site_url('admin') ?>" class="flex items-center gap-2 px-5 py-5">
    <span class="flex size-7 items-center justify-center rounded-md bg-zinc-900 text-xs font-semibold text-white">P</span>
    <span class="leading-tight">
      <span class="block text-sm font-semibold">Perpustakaan</span>
      <span class="block text-[11px] text-zinc-500">Panel Admin</span>
    </span>
  </a>
  <nav class="grid grid-cols-3 gap-1 px-3 pb-3 text-sm md:flex md:flex-col">
    <?php foreach ([
        ['Dashboard', 'admin', url_is('admin')],
        ['Buku', 'admin/buku', url_is('admin/buku*')],
        ['Kategori', 'admin/kategori', url_is('admin/kategori*')],
        ['Anggota', 'admin/pengguna', url_is('admin/pengguna*')],
        ['Peminjaman', 'admin/peminjaman', url_is('admin/peminjaman*')],
        ['Laporan', 'admin/laporan', url_is('admin/laporan*')],
    ] as [$label, $url, $active]): ?>
      <a href="<?= site_url($url) ?>" class="rounded-md px-3 py-2 <?= $active ? 'bg-zinc-900 font-medium text-white' : 'text-zinc-600 hover:bg-zinc-200' ?>">
        <?= esc($label) ?>
      </a>
    <?php endforeach ?>
  </nav>
  <div class="mt-auto flex items-center justify-between gap-3 border-t border-zinc-200 px-4 py-4 md:block md:border-0">
    <div class="min-w-0 text-xs">
      <p class="font-medium text-zinc-800"><?= esc(session('nama') ?? 'Admin Perpus') ?></p>
      <p class="truncate text-zinc-500"><?= esc(session('email') ?? 'Panel administrator') ?></p>
    </div>
    <form method="post" action="<?= site_url('logout') ?>" class="md:mt-2">
      <?= csrf_field() ?>
      <button class="w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-xs font-medium hover:bg-zinc-100">Keluar</button>
    </form>
  </div>
</aside>
