<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'description','tenant_id'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('name', $searchTerm)
                ->orLike('description', $searchTerm)
                ->orderBy('name', 'ASC')
                ->orderBy('description','ASC');                       
        }else{
            return $this->orderBy('name', 'ASC')
                ->orderBy('description','ASC');  
        }
        return $this; // No search term, return all records
    }
}
