<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id',
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'sinopsis',
        'cover_url',
        'stok_total',
        'stok_tersedia',
    ];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    /**
     * @return list<array<string, mixed>>
     */
    public function getBooksWithCategory(?int $categoryId = null): array
    {
        $builder = $this->select('books.*, categories.nama_kategori, categories.kode_rak')
            ->join('categories', 'categories.id = books.category_id');

        if ($categoryId !== null) {
            $builder->where('books.category_id', $categoryId);
        }

        return $builder
            ->orderBy('books.judul', 'ASC')
            ->findAll();
    }
}
