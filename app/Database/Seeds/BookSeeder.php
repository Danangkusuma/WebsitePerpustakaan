<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categoryRows = $this->db->table('categories')
            ->select('id, nama_kategori')
            ->get()
            ->getResultArray();
        $categoryIds = [];

        foreach ($categoryRows as $category) {
            $categoryIds[$category['nama_kategori']] = (int) $category['id'];
        }

        $books = [
            [
                'category'       => 'Pemrograman',
                'isbn'           => '9780132350884',
                'judul'          => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'penulis'        => 'Robert C. Martin',
                'penerbit'       => 'Prentice Hall',
                'tahun_terbit'   => 2008,
                'stok_total'     => 3,
                'stok_tersedia'  => 3,
            ],
            [
                'category'       => 'Pemrograman',
                'isbn'           => '9780135957059',
                'judul'          => 'The Pragmatic Programmer: Your Journey to Mastery',
                'penulis'        => 'David Thomas, Andrew Hunt',
                'penerbit'       => 'Addison-Wesley Professional',
                'tahun_terbit'   => 2019,
                'stok_total'     => 2,
                'stok_tersedia'  => 2,
            ],
            [
                'category'       => 'Jaringan Komputer',
                'isbn'           => '9780133594140',
                'judul'          => 'Computer Networking: A Top-Down Approach',
                'penulis'        => 'James F. Kurose, Keith W. Ross',
                'penerbit'       => 'Pearson',
                'tahun_terbit'   => 2013,
                'stok_total'     => 2,
                'stok_tersedia'  => 2,
            ],
            [
                'category'       => 'Basis Data',
                'isbn'           => '9780078022159',
                'judul'          => 'Database System Concepts',
                'penulis'        => 'Abraham Silberschatz, Henry F. Korth, S. Sudarshan',
                'penerbit'       => 'McGraw-Hill Education',
                'tahun_terbit'   => 2019,
                'stok_total'     => 2,
                'stok_tersedia'  => 2,
            ],
            [
                'category'       => 'Sistem Operasi',
                'isbn'           => '9781118063330',
                'judul'          => 'Operating System Concepts',
                'penulis'        => 'Abraham Silberschatz, Peter B. Galvin, Greg Gagne',
                'penerbit'       => 'Wiley',
                'tahun_terbit'   => 2012,
                'stok_total'     => 2,
                'stok_tersedia'  => 2,
            ],
        ];

        foreach ($books as $book) {
            if (! isset($categoryIds[$book['category']])) {
                throw new RuntimeException('Kategori buku tidak ditemukan: ' . $book['category']);
            }

            $exists = $this->db->table('books')
                ->where('isbn', $book['isbn'])
                ->countAllResults();

            if ($exists > 0) {
                continue;
            }

            $book['category_id'] = $categoryIds[$book['category']];
            unset($book['category']);
            $this->db->table('books')->insert($book);
        }
    }
}
