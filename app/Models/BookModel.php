<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'judul',
        'penulis',
        'isbn',
        'category_id',
        'cover',
        'stok_tersedia',
    ];
    protected $useTimestamps = false;
}
