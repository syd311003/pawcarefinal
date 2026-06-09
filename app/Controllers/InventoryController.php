<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\TransactionModel;

class InventoryController extends BaseController
{
    protected $itemModel;
    protected $transactionModel;

    public function __construct()
    {
        $this->itemModel = new ItemModel();
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        // Versi sederhana: satu admin dapat melihat seluruh persediaan.
        $items = $this->itemModel->getItemsWithCategory();

        $data = [
            'title' => 'Persediaan Barang',
            'items' => $items
        ];
        return view('inventory/index', $data);
    }

    public function in()
    {
        $itemQuery = new ItemModel();

        $data = [
            'title' => 'Catat Barang Masuk',
            'items' => $itemQuery->findAll()
        ];
        return view('inventory/in', $data);
    }

    public function storeIn()
    {
        $itemId = $this->request->getVar('item_id');
        $qty = $this->request->getVar('quantity');
        $date = $this->request->getVar('transaction_date');
        $desc = $this->request->getVar('description');

        $item = $this->itemModel->find($itemId);
        if (!$item) {
            session()->setFlashdata('error', 'Barang tidak ditemukan.');
            return redirect()->to('/inventory/in')->withInput();
        }

        if ((int) $qty <= 0) {
            session()->setFlashdata('error', 'Jumlah barang masuk harus lebih dari 0.');
            return redirect()->to('/inventory/in')->withInput();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $this->transactionModel->insert([
            'transaction_date' => $date,
            'item_id' => $itemId,
            'branch_id' => $item['branch_id'],
            'type' => 'in',
            'quantity' => $qty,
            'description' => $desc
        ]);

        $newStock = (int) $item['stock'] + (int) $qty;
        $this->itemModel->update($itemId, [
            'stock' => $newStock,
            'status' => $newStock > 0 ? 'available' : 'unavailable'
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal mencatat barang masuk.');
        } else {
            session()->setFlashdata('success', 'Barang masuk berhasil dicatat. Stok bertambah.');
        }

        return redirect()->to('/inventory');
    }

    public function out()
    {
        $itemQuery = (new ItemModel())->where('items.stock >', 0);

        $data = [
            'title' => 'Catat Barang Keluar',
            'items' => $itemQuery->findAll()
        ];
        return view('inventory/out', $data);
    }

    public function storeOut()
    {
        $itemId = $this->request->getVar('item_id');
        $qty = $this->request->getVar('quantity');
        $date = $this->request->getVar('transaction_date');
        $desc = $this->request->getVar('description');

        $item = $this->itemModel->find($itemId);

        if (!$item) {
            session()->setFlashdata('error', 'Barang tidak ditemukan.');
            return redirect()->to('/inventory/out')->withInput();
        }

        if ((int) $qty <= 0) {
            session()->setFlashdata('error', 'Jumlah barang keluar harus lebih dari 0.');
            return redirect()->to('/inventory/out')->withInput();
        }

        if ((int) $item['stock'] < (int) $qty) {
            session()->setFlashdata('error', 'Stok tidak mencukupi untuk dikeluarkan.');
            return redirect()->to('/inventory/out')->withInput();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $this->transactionModel->insert([
            'transaction_date' => $date,
            'item_id' => $itemId,
            'branch_id' => $item['branch_id'],
            'type' => 'out',
            'quantity' => $qty,
            'description' => $desc
        ]);

        $newStock = (int) $item['stock'] - (int) $qty;
        $this->itemModel->update($itemId, [
            'stock' => $newStock,
            'status' => $newStock > 0 ? 'available' : 'unavailable'
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal mencatat barang keluar.');
        } else {
            session()->setFlashdata('success', 'Barang keluar berhasil dicatat. Stok berkurang.');
        }

        return redirect()->to('/inventory');
    }
}
