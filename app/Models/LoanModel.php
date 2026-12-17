<?php

namespace App\Models;

use CodeIgniter\Model;

class LoanModel extends Model
{
    protected $table = 'loans';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'book_id',
        'tgl_pinjam',
        'jatuh_tempo',
        'tgl_kembali',
    ];
    protected $useTimestamps = false;
}
