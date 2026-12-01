<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Pemrograman', 'kode_rak' => 'INF-P'],
            ['nama_kategori' => 'Jaringan Komputer', 'kode_rak' => 'INF-JK'],
            ['nama_kategori' => 'Basis Data', 'kode_rak' => 'INF-BD'],
            ['nama_kategori' => 'Sistem Operasi', 'kode_rak' => 'INF-SO'],
        ];

        foreach ($categories as $category) {
            $exists = $this->db->table('categories')
                ->where('nama_kategori', $category['nama_kategori'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('categories')->insert($category);
            }
        }
    }
}
