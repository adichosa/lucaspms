<?php

namespace App\Models;

use App\Models\AuditableModel;

class ProjectModel extends AuditableModel
{
    protected $table = 'projects';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code','name', 'description','status',
        'client_id','contractor_id','project_location','abc',
        'occ','rcc','variance','noa','ntp','contract_duration',
        'suspension','suspension_date','resumption_date',
        'time_extension','rcd','tenant_id'
    ];

    public function search($searchTerm = '')
    {
        // if (!empty($searchTerm)) {
        //     return $this->like('name', $searchTerm)
        //                 ->orLike('code', $searchTerm)
        //                 ->orLike('description', $searchTerm)
        //                 ->orLike('status', $searchTerm);
                        

        // }

        if (!empty($searchTerm)) {
            return $this->groupStart()
                        ->like('name', $searchTerm)
                        ->orLike('code', $searchTerm)
                        ->orLike('description', $searchTerm)
                        ->orLike('status', $searchTerm)
                        ->groupEnd();
        }
        return $this; // No search term, return all records
    }

    public function getByTenant(int $tenantId, string $searchTerm = '')
    {
        return $this->where('tenant_id', $tenantId)
                    ->search($searchTerm);
    }

    public function findByTenant(int $projectId, int $tenantId)
    {
        return $this->where('id', $projectId)
                    ->where('tenant_id', $tenantId)
                    ->first();
    }
}
