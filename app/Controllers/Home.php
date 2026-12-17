<?php

namespace App\Controllers;

use App\Models\BookModel;

class Home extends BaseController
{
    public function index(): string
    {
        $terbaru = model(BookModel::class)
            ->select('books.*, categories.nama AS kategori')
            ->join('categories', 'categories.id = books.category_id')
            ->orderBy('books.id', 'DESC')
            ->findAll(8);

        return view('home', ['terbaru' => $terbaru]);
    }
}
