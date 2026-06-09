<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['transaction_date', 'item_id', 'branch_id', 'type', 'quantity', 'description'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at'; // DB only has created_at but we can set updated to false
    
    public function __construct()
    {
        parent::__construct();
        // Since transactions table only has created_at
        $this->updatedField = '';
    }

    public function getTransactionsWithItem($startDate = null, $endDate = null, $branchId = null)
    {
        $builder = $this->select('transactions.*, items.name as item_name, items.item_code, branches.name as branch_name')
                        ->join('items', 'items.id = transactions.item_id')
                        ->join('branches', 'branches.id = transactions.branch_id', 'left')
                        ->orderBy('transactions.transaction_date', 'DESC')
                        ->orderBy('transactions.id', 'DESC');
                        
        if ($branchId) {
            $builder->where('transactions.branch_id', $branchId);
        }

        if ($startDate && $endDate) {
            $builder->where('transactions.transaction_date >=', $startDate)
                    ->where('transactions.transaction_date <=', $endDate);
        }

        return $builder->findAll();
    }
}
