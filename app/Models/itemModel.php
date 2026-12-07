<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'description',
        'sku',
        'category_id',
        'unit_id',
        'unit_price',
        'brand_id',
        'model_id',
        'type',
        'tenant_id'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->select('*')  
                ->groupStart()
                    ->where('type!=', 'BOQ')
                    ->orWhere('type',NULL) 
                ->groupEnd()    
                ->groupStart()
                    ->like('name', $searchTerm)                        
                    ->orLike('description', $searchTerm)
                    ->orLike('sku', $searchTerm)
                ->groupEnd()                                            
                ->orderBy('name', 'ASC')
                ->orderBy('description', 'ASC');
        }else{
            return $this->select('*')  
                ->groupStart()              
                    ->where('type!=', 'BOQ')
                    ->orWhere('type',NULL)
                ->groupEnd()    
                ->orderBy('name', 'ASC')
                ->orderBy('description', 'ASC');
        }
        return $this; // No search term, return all records
    }
}
