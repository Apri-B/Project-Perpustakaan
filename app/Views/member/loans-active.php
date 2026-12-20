
<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>

<style>
    .loan-page {
        color: #202124;
    }

    .loan-page h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .loan-subtitle {
        color: #777;
        margin-bottom: 25px;
    }

    .loan-tabs {
        display: flex;
        gap: 25px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 22px;
    }

    .loan-tabs a {
        text-decoration: none;
        color: #777;
        padding: 12px 3px;
    }

    .loan-tabs a.active {
        color: #111;
        font-weight: 700;
        border-bottom: 2px solid #111;
    }

    .loan-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow-x: auto;
    }

    .loan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .loan-table th,
    .loan-table td {
        padding: 16px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    .loan-table th {
        color: #777;
        background: #fafafa;
        font-weight: 600;
    }

    .loan-table tr:last-child td {
        border-bottom: none;
    }

    .loan-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .loan-status.active {
        background: #dcfce7;
        color: #166534;
    }

    .loan-status.late {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-return {
        background: #111827;
        color: white;
        border: none;
        padding: 8px 13px;
        border-radius: 7px;
        cursor: pointer;
    }

    .btn-return:hover {
        background: #374151;
    }

    .loan-empty {
        text-align: center;
        padding: 45px 15px;
        color: #777;
    }

    .loan-info {
        margin-top: 20px;
        padding: 18px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
    }

    .message-success {
        padding: 12px;
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .message-error {
        padding: 12px;
        background: #fee2e2;
        color: #991b1b;
        border-radius: 8px;
        margin-bottom: 18px;
    }
</style>

<div class="loan-page">

    <h2>Peminjaman Saya</h2>

    <p class="loan-subtitle">
        Daftar buku yang sedang kamu pinjam.
    </p>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="message-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="message-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif ?>

    <div class="loan-tabs">

        <a href="<?= site_url('member/peminjaman/aktif') ?>"
           class="active">
            Aktif (<?= count($loans) ?>)
        </a>

        <a href="<?= site_url('member/peminjaman/riwayat') ?>">
            Riwayat
        </a>

    </div>

    <div class="loan-card">

        <?php if (empty($loans)): ?>

            <div class="loan-empty">
                <h3>Belum Ada Peminjaman</h3>
                <p>Buku yang sedang kamu pinjam akan muncul di sini.</p>
            </div>

        <?php else: ?>

            <table class="loan-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Perkiraan Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($loans as $i => $loan): ?>

                        <tr>

                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= esc($loan['judul']) ?></strong>
                                <br>
                                <small><?= esc($loan['penulis']) ?></small>
                            </td>

                            <td>
                                <?= esc($loan['tgl_pinjam']) ?>
                            </td>

                            <td>
                                <?= esc($loan['jatuh_tempo']) ?>
                            </td>

                            <td>
                                <?php if ($loan['hari_terlambat'] > 0): ?>
                                    <span class="loan-status late">
                                        Terlambat <?= $loan['hari_terlambat'] ?> hari
                                    </span>
                                <?php else: ?>
                                    <span class="loan-status active">
                                        Dipinjam
                                    </span>
                                <?php endif ?>
                            </td>

                            <td>Rp<?= number_format($loan['denda_sementara'], 0, ',', '.') ?></td>

                            <td>
                                <form
                                    action="<?= site_url('member/peminjaman/kembalikan/' . $loan['id']) ?>"
                                    method="post"
                                    onsubmit="return confirm('Apakah kamu yakin ingin mengembalikan buku ini?')">

                                    <?= csrf_field() ?>

                                    <button type="submit" class="btn-return">
                                        Kembalikan
                                    </button>

                                </form>
                            </td>

                        </tr>

                    <?php endforeach ?>

                </tbody>

            </table>

        <?php endif ?>

    </div>

    <div class="loan-info">
        <strong>Informasi Peminjaman</strong>
        <p>Durasi peminjaman: 7 hari.</p>
        <p>Status terlambat muncul otomatis jika tanggal jatuh tempo sudah lewat.</p>
        <p>Denda Rp1.500 per hari dihitung mulai sehari setelah tanggal jatuh tempo.</p>
    </div>

</div>

<?= $this->endSection() ?>
