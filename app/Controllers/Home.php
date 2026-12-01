<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $stockRow = $db->table('books')
            ->selectSum('stok_tersedia', 'total_stok_tersedia')
            ->get()
            ->getRowArray();
        $latestBooks = $db->table('books')
            ->select('books.id, books.judul, books.penulis, books.cover_url, books.stok_total, books.stok_tersedia, categories.nama_kategori, categories.kode_rak')
            ->join('categories', 'categories.id = books.category_id')
            ->orderBy('books.created_at', 'DESC')
            ->orderBy('books.id', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return $this->publicPage('home/index', 'Beranda', 'home', [
            'statistics' => [
                'total_books'          => (int) $db->table('books')->countAllResults(),
                'available_stock'      => (int) ($stockRow['total_stok_tersedia'] ?? 0),
                'total_categories'     => (int) $db->table('categories')->countAllResults(),
                'registered_members'   => (int) $db->table('users')
                    ->where('role', 'anggota')
                    ->countAllResults(),
            ],
            'latestBooks' => $latestBooks,
        ]);
    }

    public function about(): string
    {
        return $this->publicPage('home/about', 'Tentang', 'about');
    }

    public function katalog(): string
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->orderBy('nama_kategori', 'ASC')->findAll();
        $searchValue = $this->request->getGet('q');
        $search = is_string($searchValue) ? trim($searchValue) : '';
        $categoryValue = $this->request->getGet('category_id');
        $selectedCategory = is_string($categoryValue) && ctype_digit($categoryValue)
            ? (int) $categoryValue
            : null;

        if ($selectedCategory !== null) {
            $categoryIds = array_map(static fn (array $category): int => (int) $category['id'], $categories);

            if (! in_array($selectedCategory, $categoryIds, true)) {
                $selectedCategory = null;
            }
        }

        $books = new BookModel();
        $query = $books->select('books.*, categories.nama_kategori, categories.kode_rak')
            ->join('categories', 'categories.id = books.category_id');

        if ($search !== '') {
            $query->groupStart()
                ->like('books.judul', $search)
                ->orLike('books.penulis', $search)
                ->orLike('books.isbn', $search)
                ->groupEnd();
        }

        if ($selectedCategory !== null) {
            $query->where('books.category_id', $selectedCategory);
        }

        return $this->publicPage('home/katalog', 'Katalog Buku', 'katalog', [
            'books'            => $query->orderBy('books.judul', 'ASC')->paginate(12, 'publicCatalog'),
            'pager'            => $books->pager,
            'categories'       => $categories,
            'search'           => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function detail(int $id): string
    {
        $book = (new BookModel())
            ->select('books.*, categories.nama_kategori, categories.kode_rak')
            ->join('categories', 'categories.id = books.category_id')
            ->find($id);

        if (! is_array($book)) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        return $this->publicPage('home/detail', 'Detail Buku', 'katalog', [
            'book' => $book,
        ]);
    }

    public function ketentuan(): string
    {
        return $this->publicPage('home/ketentuan', 'Ketentuan Peminjaman', 'ketentuan');
    }

    private function publicPage(string $view, string $title, string $activePage, array $data = []): string
    {
        return view($view, array_merge([
            'pageTitle'  => $title,
            'activePage' => $activePage,
            'isLoggedIn' => session()->has('user_id'),
            'isMember'   => session()->get('role') === 'anggota',
        ], $data));
    }
}
