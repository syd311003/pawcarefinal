<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table            = 'items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['item_code', 'name', 'category_id', 'branch_id', 'price', 'stock', 'status'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getItemsWithCategory($id = null, $branchId = null)
    {
        $builder = $this->select('items.*, categories.name as category_name, branches.name as branch_name')
                        ->join('categories', 'categories.id = items.category_id')
                        ->join('branches', 'branches.id = items.branch_id', 'left');
        
        if ($branchId) {
            $builder->where('items.branch_id', $branchId);
        }

        if ($id) {
            return $builder->where('items.id', $id)->first();
        }

        return $builder->findAll();
    }
}
