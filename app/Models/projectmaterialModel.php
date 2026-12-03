<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectMaterialModel extends Model
{
    protected $table = 'project_materials';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','item_id','qty','amount','unit_price','tenant_id'
    ];

    public function search2($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->select('*')
                ->where('project_id',$searchTerm)
                ->groupStart()
                    ->like('name', $searchTerm)
                    ->orLike('description', $searchTerm)
                    ->orLike('status', $searchTerm)
                ->groupEnd();
                        

        }
        return $this; // No search term, return all records
    }

    public function search($field, $value)
    {
        return $this->where($field, $value)    
                    ->where('item_id !=', NULL)                                  
                    ->findAll();
    }

}
