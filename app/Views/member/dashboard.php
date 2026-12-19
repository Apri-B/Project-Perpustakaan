
<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>

<div class="pd-page-header">
    <h1>Halo, <?= esc($nama ?? 'Anggota') ?></h1>
    <p>Ringkasan peminjamanmu hari ini.</p>
</div>

<div class="pd-stats-grid">
    <div class="pd-stat-card">
        <h2><?= esc($pinjamanAktif ?? 0) ?></h2>
        <p>Pinjaman aktif</p>
    </div>

    <div class="pd-stat-card">
        <h2><?= esc($terlambat ?? 0) ?></h2>
        <p>Terlambat</p>
    </div>

    <div class="pd-stat-card">
        <h2><?= esc($totalDipinjam ?? 0) ?></h2>
        <p>Total dipinjam</p>
    </div>
</div>

<div class="pd-section-header">
    <h2>Pinjaman aktif</h2>
    <a href="<?= site_url('member/peminjaman/aktif') ?>">
        Lihat semua →
    </a>
</div>

<div class="pd-info-bar">
    Silakan cek halaman Peminjaman Saya untuk melihat daftar buku yang sedang dipinjam.
</div>

<?= $this->endSection() ?>
