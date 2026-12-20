<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1500px] px-5 py-8 md:px-8">
  <div class="flex flex-wrap items-start justify-between gap-4">
    <div>
    <h1 class="text-2xl font-semibold tracking-tight">Kelola Anggota</h1>
    <p class="mt-1 text-sm text-zinc-500">Daftar anggota terdaftar.</p>
    </div>
    <a href="<?= site_url('admin/pengguna/tambah') ?>" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700">+ Tambah Anggota</a>
  </div>

  <?php if ($success): ?><p class="mt-4 rounded-md bg-green-50 px-3 py-2.5 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-4 rounded-md bg-red-50 px-3 py-2.5 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>

  <form method="get" class="mt-5 flex flex-wrap items-end gap-2 rounded-lg border border-zinc-200 bg-zinc-50 p-4">
    <label class="w-full max-w-sm text-xs font-medium text-zinc-600">Cari anggota
      <input name="q" value="<?= esc($search, 'attr') ?>" placeholder="Nama atau email" class="mt-1 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm font-normal text-zinc-900">
    </label>
    <button class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Cari</button>
  </form>

  <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200">
    <table class="w-full min-w-[850px] text-left text-xs">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-3 py-3 font-medium">Nama</th>
          <th class="px-3 py-3 font-medium">Email</th>
          <th class="px-3 py-3 font-medium">No. HP</th>
          <th class="px-3 py-3 font-medium">Pinjaman aktif</th>
          <th class="px-3 py-3 font-medium">Bergabung</th>
          <th class="px-3 py-3 font-medium">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($users as $user): ?>
          <tr>
            <td class="px-3 py-2.5 font-medium">
              <?= esc($user['nama']) ?>
              <?php if ($user['role'] === 'admin'): ?><span class="ml-1 rounded bg-zinc-100 px-1.5 py-0.5 text-[10px] text-zinc-600">Admin</span><?php endif ?>
            </td>
            <td class="px-3 py-2.5"><?= esc($user['email']) ?></td>
            <td class="px-3 py-2.5"><?= esc($user['no_hp'] ?? '—') ?></td>
            <td class="px-3 py-2.5"><?= esc($user['peminjaman_aktif']) ?></td>
            <td class="px-3 py-2.5"><?= $user['created_at'] ? esc(date('d M Y', strtotime($user['created_at']))) : '—' ?></td>
            <td class="px-3 py-2.5">
              <div class="flex items-start gap-2">
                <details class="relative">
                  <summary class="cursor-pointer list-none rounded-md border border-zinc-300 px-2.5 py-1.5 hover:bg-zinc-50">Peran</summary>
                  <form method="post" action="<?= site_url('admin/pengguna/' . $user['id'] . '/role') ?>" class="absolute right-0 z-10 mt-2 flex items-center gap-2 rounded-lg border border-zinc-200 bg-white p-3 shadow-lg">
                    <?= csrf_field() ?>
                    <select name="role" class="rounded-md border border-zinc-300 px-2 py-1.5" <?= (int) $user['id'] === (int) session('user_id') ? 'disabled' : '' ?>>
                      <option value="anggota" <?= $user['role'] === 'anggota' ? 'selected' : '' ?>>Anggota</option>
                      <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <?php if ((int) $user['id'] !== (int) session('user_id')): ?><button class="rounded-md bg-zinc-900 px-2.5 py-1.5 text-white">Simpan</button><?php endif ?>
                  </form>
                </details>
                <?php if ((int) $user['id'] !== (int) session('user_id')): ?>
                  <form method="post" action="<?= site_url('admin/pengguna/' . $user['id'] . '/hapus') ?>"
                    data-confirm-danger="true"
                    data-confirm-title="<?= esc($user['jumlah_riwayat'] > 0 ? 'Anggota tidak dapat dihapus' : 'Hapus anggota?', 'attr') ?>"
                    data-confirm-message="<?= esc($user['peminjaman_aktif'] > 0
                      ? 'Akun ' . $user['nama'] . ' masih memiliki peminjaman aktif.'
                      : ($user['jumlah_riwayat'] > 0
                        ? 'Akun ' . $user['nama'] . ' memiliki riwayat peminjaman sehingga tidak dapat dihapus.'
                        : 'Akun ' . $user['nama'] . ' akan dihapus permanen.'), 'attr') ?>"
                    data-confirm-blocked="<?= $user['jumlah_riwayat'] > 0 ? 'true' : 'false' ?>">
                    <?= csrf_field() ?>
                    <button class="rounded-md border border-red-200 px-2.5 py-1.5 text-red-700 hover:bg-red-50">Hapus</button>
                  </form>
                <?php else: ?>
                  <span class="px-2 py-1.5 text-zinc-400">Akun Anda</span>
                <?php endif ?>
              </div>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $users): ?><tr><td colspan="6" class="px-3 py-10 text-center text-zinc-500">Anggota tidak ditemukan.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <p class="mt-3 text-xs text-zinc-500">Menampilkan <?= count($users) ?> pengguna. Akun yang memiliki riwayat peminjaman tidak dapat dihapus.</p>
</div>
<?= $this->endSection() ?>
