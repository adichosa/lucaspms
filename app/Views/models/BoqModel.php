<?php

namespace App\Models;

use CodeIgniter\Model;

class BoqModel extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'description','sku','category_id','unit_id',
        'unit_price','brand_id','model_id','type','components',
        'component_cols'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->where('type','BOQ')   
                ->groupStart()
                    ->like('description', $searchTerm)
                    ->orLike('name', $searchTerm)
                ->groupEnd() 
                ->orderBy('name', 'ASC');
        }else{
            return $this->select('*')
                ->where('type','BOQ')
                ->orderBy('name', 'ASC');
        }
        return $this; // No search term, return all records
    }
}
