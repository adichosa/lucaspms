<?php

namespace App\Models;

use App\Models\AuditableModel;

class InventoryModel extends AuditableModel
{
    protected $table = 'stock_movements';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'warehouse_id', 'product_id', 'movement_type', 'reference','quantity','critical_level'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('name', $searchTerm)
                        ->orLike('description', $searchTerm);                       
        }
        return $this; // No search term, return all records
    }

    public function search_2($field1, $value1, $field2, $value2)
    {
        return $this->where($field1, $value1)
                    ->where($field2, $value2)
                    ->where('movement_type','IN')
                    ->where('reference','Opening Stock')
                    ->findAll();
    }

  
}
