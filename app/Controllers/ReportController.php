<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class ReportController extends BaseController
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        $startDate = $this->request->getVar('start_date');
        $endDate = $this->request->getVar('end_date');
        
        // Versi sederhana: satu admin melihat seluruh laporan transaksi.
        $transactions = $this->transactionModel->getTransactionsWithItem($startDate, $endDate);

        $data = [
            'title' => 'Laporan Transaksi',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'transactions' => $transactions
        ];

        return view('report/index', $data);
    }
}
