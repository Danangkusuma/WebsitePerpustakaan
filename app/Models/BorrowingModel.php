<?php

namespace App\Models;

use CodeIgniter\Model;

class BorrowingModel extends Model
{
    protected $table = 'borrowings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'book_id',
        'kode_transaksi',
        'tgl_pinjam',
        'tgl_jatuh_tempo',
        'tgl_kembali',
        'denda',
        'status',
    ];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    /**
     * @return list<array<string, mixed>>
     */
    public function getBorrowingsWithDetails(?int $userId = null, ?int $limit = null): array
    {
        $builder = $this->select(
            'borrowings.*, users.nama AS nama_anggota, users.email, books.judul AS judul_buku, books.isbn'
        )
            ->join('users', 'users.id = borrowings.user_id')
            ->join('books', 'books.id = borrowings.book_id');

        if ($userId !== null) {
            $builder->where('borrowings.user_id', $userId);
        }

        return $builder
            ->orderBy('borrowings.created_at', 'DESC')
            ->orderBy('borrowings.id', 'DESC')
            ->findAll($limit);
    }
}
