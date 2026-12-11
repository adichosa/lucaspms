<?php

namespace App\Models;

use App\Models\AuditableModel;

class GasStationModel extends AuditableModel
{
    protected $table = 'gas_stations';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name','description','tenant_id'
    ];

    // public function search($searchTerm = '')
    // {
    //     if (!empty($searchTerm)) {           

    //         return $this->select('*, projects.code')
    //             ->join('projects','projects.id=rs.project_id')
    //             ->like('rs.document_no', $searchTerm)                    
    //             ->orLike('rs.revision_no', $searchTerm)
    //             ->orLike('projects.code', $searchTerm); 

    //     }
    //     return $this; // No search term, return all records
    // }

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        if ($tenantId !== null) { $this->where('tenant_id', $tenantId); }
        if (!empty($searchTerm)) {
            $this->groupStart()->like('name', $searchTerm)
                        ->orLike('description', $searchTerm)->groupEnd();
        }
        return $this;
    }
}
