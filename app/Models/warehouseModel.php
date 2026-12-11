<?php

namespace App\Models;

use App\Models\AuditableModel;

class WarehouseModel extends AuditableModel
{
    protected $table = 'warehouses';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code', 'name', 'description'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('code', $searchTerm)
                        ->orLike('name', $searchTerm);                       
        }
        return $this; // No search term, return all records
    }

    // public function search_2($field1, $value1, $field2, $value2)
    // {
    //     return $this->where($field1, $value1)
    //                 ->where($field2, $value2)
    //                 ->findAll();
    // }

  
}
