<?php

namespace App\Models;

use App\Models\AuditableModel;

class MiscCostDetailModel extends AuditableModel
{
    protected $table = 'misc_cost_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'misc_cost_id','particular','amount','remarks','tenant_id',
        
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            // return $this->select('misc_cost.*, projects.code')
            //     ->join('projects','projects.id=misc_cost.project_id')
            //     ->like('misc_cost.reference', $searchTerm)
            //     ->orLike('projects.code',$searchTerm);   
        }
        return $this; // No search term, return all records
    }
}
