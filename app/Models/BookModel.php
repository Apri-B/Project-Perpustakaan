<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'category_id', 
        'judul', 
        'penulis', 
        'isbn', 
        'tahun', 
        'sinopsis', 
        'cover', 
        'stok_total', 
        'stok_tersedia'
        ];
    protected $useTimestamps = false;
}
