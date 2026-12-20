<header class="border-b border-zinc-200">
  <div class="mx-auto flex min-h-16 max-w-[1248px] flex-wrap items-center justify-between gap-3 px-6 py-3">

    <nav class="flex flex-wrap items-center gap-6 text-sm">

      <a href="<?= site_url('/') ?>" class="mr-4 flex items-center gap-2 text-base font-semibold">
        <span class="flex size-6 items-center justify-center rounded-md bg-zinc-900 text-xs text-white">P</span>
        Perpustakaan Digital
      </a>

      <?php if (! session('user_id') || session('role') !== 'admin'): ?>
        <a href="<?= site_url('/') ?>" class="<?= url_is('/') ? 'font-medium' : 'text-zinc-500' ?>">
          Beranda
        </a>

        <a href="<?= site_url('katalog') ?>" class="<?= url_is('katalog*') || url_is('buku*') ? 'font-medium' : 'text-zinc-500' ?>">
          Katalog
        </a>
      <?php endif ?>

      <?php if (session('user_id') && session('role') === 'admin'): ?>

        <a href="<?= site_url('admin') ?>" class="<?= url_is('admin') ? 'font-medium' : 'text-zinc-500' ?>">
          Dashboard Admin
        </a>

        <a href="<?= site_url('admin/buku') ?>" class="<?= url_is('admin/buku*') ? 'font-medium' : 'text-zinc-500' ?>">
          Kelola Buku
        </a>

        <a href="<?= site_url('admin/pengguna') ?>" class="<?= url_is('admin/pengguna*') ? 'font-medium' : 'text-zinc-500' ?>">
          Kelola Pengguna
        </a>

        <a href="<?= site_url('admin/peminjaman') ?>" class="<?= url_is('admin/peminjaman*') ? 'font-medium' : 'text-zinc-500' ?>">
          Peminjaman
        </a>

        <a href="<?= site_url('admin/laporan') ?>" class="<?= url_is('admin/laporan*') ? 'font-medium' : 'text-zinc-500' ?>">
          Laporan
        </a>

      <?php endif ?>

      <?php if (session('user_id') && session('role') === 'anggota'): ?>

        <a href="<?= site_url('member/dashboard') ?>"
           class="<?= url_is('member/dashboard') ? 'font-medium' : 'text-zinc-500' ?>">
          Dashboard
        </a>

        <a href="<?= site_url('member/peminjaman/aktif') ?>"
           class="<?= url_is('member/peminjaman/*') ? 'font-medium' : 'text-zinc-500' ?>">
          Peminjaman Saya
        </a>

        <a href="<?= site_url('member/profil') ?>"
           class="<?= url_is('member/profil') ? 'font-medium' : 'text-zinc-500' ?>">
          Profil
        </a>

      <?php endif ?>

    </nav>

    <div class="flex items-center gap-3 text-sm font-medium">

      <?php if (session('user_id')): ?>

        <span class="flex size-8 items-center justify-center rounded-full bg-zinc-100">
          <?= esc(substr(session('nama') ?? 'U', 0, 1)) ?>
        </span>

        <span><?= esc(session('nama')) ?></span>

        <form method="post" action="<?= site_url('logout') ?>">
          <?= csrf_field() ?>
          <button class="rounded-md border border-zinc-300 px-4 py-2">
            Keluar
          </button>
        </form>

      <?php else: ?>

        <a href="<?= site_url('login') ?>" class="rounded-md border border-zinc-300 px-4 py-2">
          Masuk
        </a>

        <a href="<?= site_url('daftar') ?>" class="rounded-md bg-zinc-900 px-4 py-2 text-white">
          Daftar
        </a>

      <?php endif ?>

    </div>
  </div>
</header>
