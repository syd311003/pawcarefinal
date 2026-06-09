<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Master Kategori',
            'categories' => $this->categoryModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('category/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Kategori',
        ];

        return view('category/create', $data);
    }

    public function create()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                ],
            ],
            'description' => [
                'rules'  => 'permit_empty|max_length[255]',
                'errors' => [
                    'max_length' => 'Deskripsi maksimal 255 karakter.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->insert([
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()
            ->to(base_url('category'))
            ->with('success', 'Data kategori berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw PageNotFoundException::forPageNotFound(
                'Data kategori tidak ditemukan.'
            );
        }

        $data = [
            'title'    => 'Edit Kategori',
            'category' => $category,
        ];

        return view('category/edit', $data);
    }

    public function update($id = null)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()
                ->to(base_url('category'))
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                ],
            ],
            'description' => [
                'rules'  => 'permit_empty|max_length[255]',
                'errors' => [
                    'max_length' => 'Deskripsi maksimal 255 karakter.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->update($id, [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()
            ->to(base_url('category'))
            ->with('success', 'Data kategori berhasil diubah.');
    }

    public function delete($id = null)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()
                ->to(base_url('category'))
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        try {
            $this->categoryModel->delete($id);

            return redirect()
                ->to(base_url('category'))
                ->with('success', 'Data kategori berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->to(base_url('category'))
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih digunakan pada data barang.'
                );
        }
    }
}