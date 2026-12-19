<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>

<?php
$namaAnggota = $nama ?? session('nama') ?? 'Anggota';
$emailAnggota = session('email') ?? 'anggota@perpus.test';
?>

<div class="pd-page-header">
    <h1>Profil</h1>
    <p>Informasi akun anggota perpustakaan.</p>
</div>

<div class="pd-profile-grid">

    <div class="pd-profile-card">
        <div class="pd-profile-avatar">
            <?= esc(strtoupper(substr($namaAnggota, 0, 1))) ?>
        </div>

        <h2><?= esc($namaAnggota) ?></h2>

        <p class="pd-profile-email">
            <?= esc($emailAnggota) ?>
        </p>

        <span class="pd-badge pd-badge-gray">
            Anggota
        </span>
    </div>

    <div class="pd-form-card">
        <h2>Data diri</h2>

        <form method="post">

            <?= csrf_field() ?>

            <div class="pd-form-grid">

                <div class="pd-form-group">
                    <label for="nama">Nama lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="<?= esc($namaAnggota) ?>"
                    >
                </div>

                <div class="pd-form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= esc($emailAnggota) ?>"
                    >
                </div>

                <div class="pd-form-group">
                    <label for="no_hp">No. HP</label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        placeholder="Masukkan nomor HP"
                    >
                </div>

                <div class="pd-form-group">
                    <label for="alamat">Alamat</label>
                    <input
                        type="text"
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat"
                    >
                </div>

            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px;">
                <button type="submit" class="pd-button">
                    Simpan Perubahan
                </button>

                <button type="reset" class="pd-button">
                    Batal
                </button>
            </div>

        </form>
    </div>

</div>

<?= $this->endSection() ?>
