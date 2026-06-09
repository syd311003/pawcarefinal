<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\TransactionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Versi sederhana: hanya satu admin, jadi semua data ditampilkan tanpa filter cabang.
        $itemQuery = function () {
            return new ItemModel();
        };

        $transactionQuery = function () {
            return new TransactionModel();
        };

        $totalItems = $itemQuery()->countAllResults();
        $totalStock = (int) (($itemQuery()->selectSum('stock')->first()['stock']) ?? 0);
        $totalInventoryValue = (float) (($itemQuery()->select('SUM(items.stock * items.price) AS total_value')->first()['total_value']) ?? 0);
        $availableItems = $itemQuery()->where('items.stock >', 0)->countAllResults();
        $emptyStock = $itemQuery()->where('items.stock <=', 0)->countAllResults();
        $lowStock = $itemQuery()->where('items.stock >', 0)->where('items.stock <', 10)->countAllResults();

        $totalIn = (int) (($transactionQuery()->where('transactions.type', 'in')->selectSum('quantity')->first()['quantity']) ?? 0);
        $totalOut = (int) (($transactionQuery()->where('transactions.type', 'out')->selectSum('quantity')->first()['quantity']) ?? 0);
        $todayIn = (int) (($transactionQuery()->where('transactions.type', 'in')->where('transactions.transaction_date', date('Y-m-d'))->selectSum('quantity')->first()['quantity']) ?? 0);
        $todayOut = (int) (($transactionQuery()->where('transactions.type', 'out')->where('transactions.transaction_date', date('Y-m-d'))->selectSum('quantity')->first()['quantity']) ?? 0);

        $highStock = $itemQuery()->orderBy('items.stock', 'DESC')->first();
        $lowStockItems = $itemQuery()->where('items.stock <', 10)->orderBy('items.stock', 'ASC')->findAll(5);
        $recentTransactions = $transactionQuery()
            ->select('transactions.*, items.name as item_name, items.item_code')
            ->join('items', 'items.id = transactions.item_id')
            ->orderBy('transactions.transaction_date', 'DESC')
            ->orderBy('transactions.id', 'DESC')
            ->findAll(5);

        $data = [
            'title' => 'Dashboard',
            'total_items' => $totalItems,
            'total_stock' => $totalStock,
            'available_items' => $availableItems,
            'empty_stock' => $emptyStock,
            'low_stock' => $lowStock,
            'total_inventory_value' => $totalInventoryValue,
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'today_in' => $todayIn,
            'today_out' => $todayOut,
            'high_stock' => $highStock,
            'low_stock_items' => $lowStockItems,
            'recent_transactions' => $recentTransactions,
        ];

        return view('dashboard/index', $data);
    }
}
