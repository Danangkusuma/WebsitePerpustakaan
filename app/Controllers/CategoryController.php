<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    private const PER_PAGE = 10;

    public function index()
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel
            ->orderBy('nama_kategori', 'ASC')
            ->paginate(self::PER_PAGE);

        return view('categories/index', [
            'pageTitle'  => 'Kelola Kategori',
            'categories' => $categories,
            'pager'      => $categoryModel->pager,
        ]);
    }

    public function new()
    {
        return view('categories/create', [
            'pageTitle' => 'Tambah Kategori',
            'category'  => [
                'nama_kategori' => '',
                'kode_rak'      => '',
            ],
            'errors' => [],
        ]);
    }

    public function create()
    {
        $categoryData = [
            'nama_kategori' => $this->postString('nama_kategori'),
            'kode_rak'      => strtoupper($this->postString('kode_rak')),
        ];
        $rules = [
            'nama_kategori' => 'required|max_length[100]',
            'kode_rak'      => 'required|max_length[20]',
        ];
        $messages = [
            'nama_kategori' => [
                'required'   => 'Nama kategori wajib diisi.',
                'max_length' => 'Nama kategori maksimal 100 karakter.',
            ],
            'kode_rak' => [
                'required'   => 'Kode rak wajib diisi.',
                'max_length' => 'Kode rak maksimal 20 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return view('categories/create', [
                'pageTitle'  => 'Tambah Kategori',
                'category'   => $categoryData,
                'validation' => $this->validator,
            ]);
        }

        $categories = new CategoryModel();

        if ($categories->insert($categoryData) === false) {
            return view('categories/create', [
                'pageTitle' => 'Tambah Kategori',
                'category'  => $categoryData,
                'errors'    => ['form' => 'Kategori gagal disimpan. Silakan coba kembali.'],
            ]);
        }

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = (new CategoryModel())->find($id);

        if (! is_array($category)) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        return view('categories/edit', [
            'pageTitle' => 'Ubah Kategori',
            'category'  => $category,
            'errors'    => [],
        ]);
    }

    public function update(int $id)
    {
        $categories = new CategoryModel();
        $category = $categories->find($id);

        if (! is_array($category)) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $categoryData = [
            'nama_kategori' => $this->postString('nama_kategori'),
            'kode_rak'      => strtoupper($this->postString('kode_rak')),
        ];
        $rules = [
            'nama_kategori' => 'required|max_length[100]',
            'kode_rak'      => 'required|max_length[20]',
        ];
        $messages = [
            'nama_kategori' => [
                'required'   => 'Nama kategori wajib diisi.',
                'max_length' => 'Nama kategori maksimal 100 karakter.',
            ],
            'kode_rak' => [
                'required'   => 'Kode rak wajib diisi.',
                'max_length' => 'Kode rak maksimal 20 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return view('categories/edit', [
                'pageTitle'  => 'Ubah Kategori',
                'category'   => array_merge($category, $categoryData),
                'validation' => $this->validator,
            ]);
        }

        if (! $categories->update($id, $categoryData)) {
            return view('categories/edit', [
                'pageTitle' => 'Ubah Kategori',
                'category'  => array_merge($category, $categoryData),
                'errors'    => ['form' => 'Kategori gagal diperbarui. Silakan coba kembali.'],
            ]);
        }

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $categories = new CategoryModel();

        if (! is_array($categories->find($id))) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        if ((new BookModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh buku.');
        }

        if (! $categories->delete($id)) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori gagal dihapus.');
        }

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function postString(string $field): string
    {
        $value = $this->request->getPost($field);

        return is_scalar($value) ? trim((string) $value) : '';
    }
}
