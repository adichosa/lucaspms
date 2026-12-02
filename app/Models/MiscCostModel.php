<?php

namespace App\Models;

use CodeIgniter\Model;

class MiscCostModel extends Model
{
    protected $table = 'misc_cost';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','date','grand_total','approved_by', 'invoice_no',
        'created_at','created_by','modified_at','modified_by'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('misc_cost.*, projects.code')
                ->join('projects','projects.id=misc_cost.project_id')
                ->like('misc_cost.reference', $searchTerm)
                ->orLike('projects.code',$searchTerm);   
        }
        return $this; // No search term, return all records
    }
}
