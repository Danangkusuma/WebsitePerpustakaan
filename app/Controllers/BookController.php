<?php

namespace App\Controllers;

use App\Libraries\GoogleBooks;
use App\Models\BookModel;
use App\Models\CategoryModel;

class BookController extends BaseController
{
    private const PER_PAGE = 10;

    public function index()
    {
        $searchValue = $this->request->getGet('q');
        $search = is_string($searchValue) ? trim($searchValue) : '';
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

        return view('books/index', [
            'pageTitle' => 'Katalog Buku',
            'books'     => $query->orderBy('books.judul', 'ASC')->paginate(self::PER_PAGE, 'books'),
            'pager'     => $books->pager,
            'search'    => $search,
        ]);
    }

    public function create()
    {
        return view('books/create', [
            'pageTitle'  => 'Tambah Buku',
            'categories' => $this->categories(),
            'formData'   => $this->emptyBookForm(),
            'errors'     => [],
        ]);
    }

    public function store()
    {
        $formData = $this->bookFormData();

        if (! $this->validate($this->bookRules(), $this->bookMessages())) {
            return view('books/create', [
                'pageTitle'  => 'Tambah Buku',
                'categories' => $this->categories(),
                'formData'   => $formData,
                'validation' => $this->validator,
            ]);
        }

        $data = $this->prepareBookData($formData);
        $data['stok_tersedia'] = $data['stok_total'];
        $books = new BookModel();

        if ($books->insert($data) === false) {
            return view('books/create', [
                'pageTitle'  => 'Tambah Buku',
                'categories' => $this->categories(),
                'formData'   => $formData,
                'errors'     => ['form' => 'Buku gagal disimpan. Periksa kembali data dan coba lagi.'],
            ]);
        }

        return redirect()->to('/admin/books')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $book = (new BookModel())->find($id);

        if (! is_array($book)) {
            return redirect()->to('/admin/books')
                ->with('error', 'Buku tidak ditemukan.');
        }

        return view('books/edit', [
            'pageTitle'  => 'Ubah Buku',
            'categories' => $this->categories(),
            'book'       => $book,
            'formData'   => $this->bookFormDataFromRow($book),
            'errors'     => [],
        ]);
    }

    public function update(int $id)
    {
        $books = new BookModel();
        $book = $books->find($id);

        if (! is_array($book)) {
            return redirect()->to('/admin/books')
                ->with('error', 'Buku tidak ditemukan.');
        }

        $formData = $this->bookFormData();

        if (! $this->validate($this->bookRules($id), $this->bookMessages())) {
            return view('books/edit', [
                'pageTitle'  => 'Ubah Buku',
                'categories' => $this->categories(),
                'book'       => $book,
                'formData'   => $formData,
                'validation' => $this->validator,
            ]);
        }

        $db = db_connect();
        $db->transStart();
        $stockBuilder = $db->table('books')
            ->select('stok_total, stok_tersedia')
            ->where('id', $id);
        $stockSql = $stockBuilder->getCompiledSelect();

        if ($db->DBDriver === 'MySQLi') {
            $stockSql .= ' FOR UPDATE';
        }

        $currentStock = $db->query($stockSql)->getRowArray();

        if (! is_array($currentStock)) {
            $db->transRollback();

            return redirect()->to('/admin/books')
                ->with('error', 'Buku tidak ditemukan.');
        }

        $currentTotal = max(0, (int) $currentStock['stok_total']);
        $currentAvailable = min($currentTotal, max(0, (int) $currentStock['stok_tersedia']));
        $borrowedCount = $currentTotal - $currentAvailable;
        $data = $this->prepareBookData($formData);

        if ($data['stok_total'] < $borrowedCount) {
            $db->transRollback();

            return view('books/edit', [
                'pageTitle'  => 'Ubah Buku',
                'categories' => $this->categories(),
                'book'       => $book,
                'formData'   => $formData,
                'errors'     => [
                    'stok_total' => 'Stok total tidak boleh kurang dari jumlah buku yang sedang dipinjam (' . $borrowedCount . ').',
                ],
            ]);
        }

        $data['stok_tersedia'] = max(0, $data['stok_total'] - $borrowedCount);
        $updated = $books->update($id, $data);
        $db->transComplete();

        if (! $updated || $db->transStatus() === false) {
            return redirect()->to('/admin/books')
                ->with('error', 'Buku gagal diperbarui. Silakan periksa kembali data.');
        }

        return redirect()->to('/admin/books')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $books = new BookModel();

        if (! is_array($books->find($id))) {
            return redirect()->to('/admin/books')
                ->with('error', 'Buku tidak ditemukan.');
        }

        if (db_connect()->table('borrowings')->where('book_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/books')
                ->with('error', 'Buku tidak dapat dihapus karena tercatat dalam transaksi peminjaman.');
        }

        if (! $books->delete($id)) {
            return redirect()->to('/admin/books')
                ->with('error', 'Buku gagal dihapus.');
        }

        return redirect()->to('/admin/books')
            ->with('success', 'Buku berhasil dihapus.');
    }

    public function lookupIsbn(string $isbn)
    {
        return $this->response->setJSON((new GoogleBooks())->fetchByIsbn($isbn));
    }

    private function categories(): array
    {
        return (new CategoryModel())->orderBy('nama_kategori', 'ASC')->findAll();
    }

    private function emptyBookForm(): array
    {
        return [
            'category_id'   => '',
            'isbn'          => '',
            'judul'         => '',
            'penulis'       => '',
            'penerbit'      => '',
            'tahun_terbit'  => '',
            'sinopsis'      => '',
            'cover_url'     => '',
            'stok_total'    => '1',
        ];
    }

    private function bookFormData(): array
    {
        $formData = [];

        foreach (array_keys($this->emptyBookForm()) as $field) {
            $formData[$field] = $this->postString($field);
        }

        return $formData;
    }

    private function postString(string $field): string
    {
        $value = $this->request->getPost($field);

        return is_scalar($value) ? trim((string) $value) : '';
    }

    private function bookFormDataFromRow(array $book): array
    {
        $formData = [];

        foreach (array_keys($this->emptyBookForm()) as $field) {
            $formData[$field] = (string) ($book[$field] ?? '');
        }

        return $formData;
    }

    private function bookRules(?int $ignoreId = null): array
    {
        $isbnRule = $ignoreId === null
            ? 'required|max_length[20]|is_unique[books.isbn]'
            : 'required|max_length[20]|is_unique[books.isbn,id,' . $ignoreId . ']';

        return [
            'category_id'  => 'required|integer|is_not_unique[categories.id]',
            'isbn'         => $isbnRule,
            'judul'        => 'required|max_length[255]',
            'penulis'      => 'required|max_length[150]',
            'penerbit'     => 'required|max_length[100]',
            'tahun_terbit' => 'required|integer|greater_than_equal_to[1901]|less_than_equal_to[2155]',
            'sinopsis'     => 'permit_empty|max_length[65535]',
            'cover_url'    => 'permit_empty|valid_url_strict|max_length[255]',
            'stok_total'   => 'required|integer|greater_than_equal_to[1]',
        ];
    }

    private function bookMessages(): array
    {
        return [
            'category_id' => [
                'required'       => 'Kategori buku wajib dipilih.',
                'integer'        => 'Kategori yang dipilih tidak valid.',
                'is_not_unique'  => 'Kategori yang dipilih tidak ditemukan.',
            ],
            'isbn' => [
                'required'   => 'ISBN wajib diisi.',
                'max_length' => 'ISBN maksimal 20 karakter.',
                'is_unique'  => 'ISBN sudah terdaftar.',
            ],
            'judul' => [
                'required'   => 'Judul buku wajib diisi.',
                'max_length' => 'Judul maksimal 255 karakter.',
            ],
            'penulis' => [
                'required'   => 'Nama penulis wajib diisi.',
                'max_length' => 'Nama penulis maksimal 150 karakter.',
            ],
            'penerbit' => [
                'required'   => 'Nama penerbit wajib diisi.',
                'max_length' => 'Nama penerbit maksimal 100 karakter.',
            ],
            'tahun_terbit' => [
                'required'                => 'Tahun terbit wajib diisi.',
                'integer'                 => 'Tahun terbit harus berupa angka.',
                'greater_than_equal_to'   => 'Tahun terbit minimal 1901.',
                'less_than_equal_to'      => 'Tahun terbit maksimal 2155.',
            ],
            'sinopsis' => [
                'max_length' => 'Sinopsis maksimal 65535 karakter.',
            ],
            'cover_url' => [
                'valid_url_strict' => 'URL sampul harus berupa alamat HTTP atau HTTPS yang valid.',
                'max_length'       => 'URL sampul maksimal 255 karakter.',
            ],
            'stok_total' => [
                'required'                => 'Stok total wajib diisi.',
                'integer'                 => 'Stok total harus berupa angka bulat.',
                'greater_than_equal_to'   => 'Stok total minimal 1.',
            ],
        ];
    }

    private function prepareBookData(array $formData): array
    {
        return [
            'category_id'  => (int) $formData['category_id'],
            'isbn'         => $formData['isbn'],
            'judul'        => $formData['judul'],
            'penulis'      => $formData['penulis'],
            'penerbit'     => $formData['penerbit'],
            'tahun_terbit' => (int) $formData['tahun_terbit'],
            'sinopsis'     => $formData['sinopsis'] === '' ? null : $formData['sinopsis'],
            'cover_url'    => $formData['cover_url'] === '' ? null : $formData['cover_url'],
            'stok_total'   => (int) $formData['stok_total'],
        ];
    }
}
