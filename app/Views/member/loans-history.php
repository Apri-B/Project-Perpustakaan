
<?= $this->extend('layouts/member') ?>

<?= $this->section('content') ?>

<style>
    .history-page {
        color: #202124;
    }

    .history-page h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .history-subtitle {
        color: #777;
        margin-bottom: 25px;
    }

    .history-tabs {
        display: flex;
        gap: 25px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 22px;
    }

    .history-tabs a {
        text-decoration: none;
        color: #777;
        padding: 12px 3px;
    }

    .history-tabs a.active {
        color: #111;
        font-weight: 700;
        border-bottom: 2px solid #111;
    }

    .history-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .history-table th,
    .history-table td {
        padding: 16px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    .history-table th {
        color: #777;
        background: #fafafa;
        font-weight: 600;
    }

    .history-table tr:last-child td {
        border-bottom: none;
    }

    .returned-badge {
        display: inline-block;
        padding: 6px 12px;
        background: #dcfce7;
        color: #166534;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .history-empty {
        text-align: center;
        padding: 40px 15px;
        color: #777;
    }
</style>

<div class="history-page">

    <h2>Riwayat Peminjaman</h2>

    <p class="history-subtitle">
        Daftar buku yang sudah kamu kembalikan.
    </p>

    <div class="history-tabs">
        <a href="<?= site_url('member/peminjaman/aktif') ?>">
            Aktif
        </a>

        <a href="<?= site_url('member/peminjaman/riwayat') ?>"
           class="active">
            Riwayat (<?= count($loans) ?>)
        </a>
    </div>

    <div class="history-card">

        <?php if (empty($loans)): ?>

            <div class="history-empty">
                <h3>Belum Ada Riwayat</h3>
                <p>Buku yang sudah dikembalikan akan muncul di sini.</p>
            </div>

        <?php else: ?>

            <table class="history-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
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

                            <td><?= esc($loan['tgl_pinjam']) ?></td>

                            <td><?= esc($loan['jatuh_tempo']) ?></td>

                            <td><?= esc($loan['tgl_kembali']) ?></td>

                            <td>Rp<?= number_format((int) $loan['denda'], 0, ',', '.') ?></td>

                            <td>
                                <span class="returned-badge">
                                    Dikembalikan
                                </span>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>

        <?php endif ?>

    </div>

</div>

<?= $this->endSection() ?>
