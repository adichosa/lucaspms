<?php

namespace App\Models;

use App\Models\AuditableModel;

class EquipmentOperatorModel extends AuditableModel
{
    protected $table = 'equipment_operators';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'address', 'contact_no', 'tenant_id'
    ];

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        if ($tenantId !== null) { $this->where('tenant_id', $tenantId); }
        if (!empty($searchTerm)) {
            $this->groupStart()->like('name', $searchTerm)
                        ->orLike('address', $searchTerm)
                        ->orLike('contact_no', $searchTerm)->groupEnd();
        }
        return $this;
    }
}
