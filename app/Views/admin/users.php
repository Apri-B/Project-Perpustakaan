<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-[1248px] px-6 py-10">
  <div>
    <p class="text-sm font-semibold text-zinc-500">ADMIN / PENGGUNA</p>
    <h1 class="mt-1 text-3xl font-bold">Kelola Pengguna</h1>
    <p class="mt-2 text-sm text-zinc-500">Periksa profil dan atur peran anggota atau admin.</p>
  </div>

  <?php if ($success): ?><p class="mt-5 rounded-lg bg-green-50 p-3 text-sm text-green-800"><?= esc($success) ?></p><?php endif ?>
  <?php if ($error): ?><p class="mt-5 rounded-lg bg-red-50 p-3 text-sm text-red-700"><?= esc($error) ?></p><?php endif ?>

  <div class="mt-6 overflow-x-auto rounded-xl border border-zinc-200">
    <table class="w-full min-w-[950px] text-left text-sm">
      <thead class="bg-zinc-50 text-zinc-500">
        <tr>
          <th class="px-4 py-3 font-medium">Nama / Email</th>
          <th class="px-4 py-3 font-medium">Kontak</th>
          <th class="px-4 py-3 font-medium">Alamat</th>
          <th class="px-4 py-3 font-medium">Peran</th>
          <th class="px-4 py-3 font-medium">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-100">
        <?php foreach ($users as $user): ?>
          <tr>
            <td class="px-4 py-3"><strong><?= esc($user['nama']) ?></strong><br><span class="text-zinc-500"><?= esc($user['email']) ?></span></td>
            <td class="px-4 py-3"><?= esc($user['no_hp'] ?? '-') ?></td>
            <td class="max-w-[240px] px-4 py-3"><?= esc($user['alamat'] ?? '-') ?></td>
            <td class="px-4 py-3">
              <form method="post" action="<?= site_url('admin/pengguna/' . $user['id'] . '/role') ?>" class="flex items-center gap-2">
                <?= csrf_field() ?>
                <select name="role" class="rounded-md border border-zinc-300 px-2 py-1" <?= (int) $user['id'] === (int) session('user_id') ? 'disabled' : '' ?>>
                  <option value="anggota" <?= $user['role'] === 'anggota' ? 'selected' : '' ?>>Anggota</option>
                  <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <?php if ((int) $user['id'] !== (int) session('user_id')): ?><button class="font-medium underline">Simpan</button><?php endif ?>
              </form>
            </td>
            <td class="px-4 py-3">
              <?php if ((int) $user['id'] !== (int) session('user_id')): ?>
                <form method="post" action="<?= site_url('admin/pengguna/' . $user['id'] . '/hapus') ?>" onsubmit="return confirm('Hapus akun pengguna ini?')">
                  <?= csrf_field() ?>
                  <button class="font-medium text-red-700 underline">Hapus</button>
                </form>
              <?php else: ?>
                <span class="text-zinc-400">Akun aktif</span>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (! $users): ?><tr><td colspan="5" class="px-4 py-10 text-center text-zinc-500">Belum ada pengguna.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <p class="mt-3 text-xs text-zinc-500">Akun yang memiliki riwayat peminjaman tidak dapat dihapus agar catatan transaksi tetap terjaga.</p>
</div>
<?= $this->endSection() ?>
