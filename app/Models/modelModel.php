<?php

namespace App\Models;

use App\Models\AuditableModel;

class ModelModel extends AuditableModel
{
    protected $table = 'models';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'description','tenant_id'
    ];

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        if ($tenantId !== null) { $this->where('tenant_id', $tenantId); }
        if (!empty($searchTerm)) {
            $this->groupStart()->like('name', $searchTerm)
                ->orLike('description', $searchTerm)
                ->groupEnd()
                ->orderBy('name', 'ASC')
                ->orderBy('description','ASC');                         
        }else{
             return $this->orderBy('name', 'ASC')
                ->orderBy('description','ASC'); 
        }
        return $this; // No search term, return all records
    }
}
