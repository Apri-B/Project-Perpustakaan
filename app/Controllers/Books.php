<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Books extends BaseController
{
    public function index(): string
    {
        $model = model(BookModel::class);
        $model->select('books.*, categories.nama AS kategori')
            ->join('categories', 'categories.id = books.category_id');

        if ($q = $this->request->getGet('q')) {
            $model->groupStart()->like('judul', $q)
                ->orLike('penulis', $q)->orLike('isbn', $q)->groupEnd();
        }
        if ($kat = $this->request->getGet('kategori')) {
            $model->where('category_id', $kat);
        }

        return view('books/index', [
            'books'      => $model->orderBy('books.id', 'DESC')->paginate(8),
            'pager'      => $model->pager,
            'categories' => model(CategoryModel::class)->findAll(),
        ]);
    }

    public function show(int $id): string
    {
        $book = model(BookModel::class)
            ->select('books.*, categories.nama AS kategori')
            ->join('categories', 'categories.id = books.category_id')
            ->find($id);

        if ($book === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('books/show', ['book' => $book]);
    }
}
