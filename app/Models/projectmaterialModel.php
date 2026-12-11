<?php

namespace App\Models;

use App\Models\AuditableModel;

class ProjectMaterialModel extends AuditableModel
{
    protected $table = 'project_materials';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','item_id','qty','amount','unit_price','tenant_id'
    ];

    // public function search2($searchTerm = '')
    // {
    //     if (!empty($searchTerm)) {
    //         return $this->select('*')
    //             ->where('project_id',$searchTerm)
    //             ->groupStart()
    //                 ->like('name', $searchTerm)
    //                 ->orLike('description', $searchTerm)
    //                 ->orLike('status', $searchTerm)
    //             ->groupEnd();
                        

    //     }
    //     return $this; // No search term, return all records
    // }


    public function search2($projectId = 0, $tenantId = 0)
    {
        $projectId = (int) $projectId;
        $tenantId = (int) $tenantId;

        // Do not return anything without valid tenant/project IDs
        if ($projectId <= 0 || $tenantId <= 0) {
            return $this->where('1 = 0', null, false);
        }

        return $this
            ->where('tenant_id', $tenantId)
            ->where('project_id', $projectId);
    }


    public function search($field, $value)
    {
        return $this->where($field, $value)    
                    ->where('item_id !=', NULL)                                  
                    ->findAll();
    }

}
