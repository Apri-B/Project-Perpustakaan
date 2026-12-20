<?php

namespace App\Libraries;

use RuntimeException;

final class LoanService
{
    public function returnLoan(int $loanId, ?int $userId = null): ?int
    {
        $db = db_connect();
        $db->transBegin();

        $sql = 'SELECT * FROM loans WHERE id = ? AND tgl_kembali IS NULL';
        $parameters = [$loanId];

        if ($userId !== null) {
            $sql .= ' AND user_id = ?';
            $parameters[] = $userId;
        }

        $loan = $db->query($sql . ' FOR UPDATE', $parameters)->getRowArray();

        if ($loan === null) {
            $db->transRollback();

            return null;
        }

        $returnDate = date('Y-m-d');
        $fine = LoanFine::amount($loan['jatuh_tempo'], $returnDate);

        $db->table('loans')
            ->where('id', $loanId)
            ->where('tgl_kembali', null)
            ->update([
                'tgl_kembali' => $returnDate,
                'denda'       => $fine,
            ]);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return null;
        }

        $db->table('books')
            ->set('stok_tersedia', 'stok_tersedia + 1', false)
            ->where('id', $loan['book_id'])
            ->update();

        if ($db->transStatus() === false) {
            $db->transRollback();

            throw new RuntimeException('Gagal menyimpan pengembalian buku.');
        }

        $db->transCommit();

        return $fine;
    }
}
