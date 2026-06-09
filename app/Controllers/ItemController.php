<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\CategoryModel;

class ItemController extends BaseController
{
    protected $itemModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->itemModel = new ItemModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        // Versi sederhana: satu admin dapat mengelola semua barang.
        $items = $this->itemModel->getItemsWithCategory();

        $data = [
            'title' => 'Master Barang',
            'items' => $items
        ];
        return view('item/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Barang',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('item/create', $data);
    }

    public function create()
    {
        $this->itemModel->save([
            'item_code' => $this->request->getVar('item_code'),
            'name' => $this->request->getVar('name'),
            'category_id' => $this->request->getVar('category_id'),
            'branch_id' => 1,
            'price' => $this->request->getVar('price'),
            'stock' => $this->request->getVar('stock'),
            'status' => $this->request->getVar('stock') > 0 ? 'available' : 'unavailable'
        ]);
        session()->setFlashdata('success', 'Data barang berhasil ditambahkan.');
        return redirect()->to('/item');
    }

    public function edit($id = null)
    {
        $data = [
            'title' => 'Edit Barang',
            'item' => $this->itemModel->find($id),
            'categories' => $this->categoryModel->findAll()
        ];
        return view('item/edit', $data);
    }

    public function update($id = null)
    {
        $stock = $this->request->getVar('stock');
        $this->itemModel->update($id, [
            'item_code' => $this->request->getVar('item_code'),
            'name' => $this->request->getVar('name'),
            'category_id' => $this->request->getVar('category_id'),
            'price' => $this->request->getVar('price'),
            'stock' => $stock,
            'status' => $stock > 0 ? 'available' : 'unavailable'
        ]);
        session()->setFlashdata('success', 'Data barang berhasil diubah.');
        return redirect()->to('/item');
    }

    public function delete($id = null)
    {
        $this->itemModel->delete($id);
        session()->setFlashdata('success', 'Data barang berhasil dihapus.');
        return redirect()->to('/item');
    }
}
