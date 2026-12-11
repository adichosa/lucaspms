<?php

namespace App\Models;

use App\Models\AuditableModel;

class SupplierModel extends AuditableModel
{
    protected $table = 'suppliers';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'contact_person', 'email', 'phone', 'address', 'created_at','terms', 'tenant_id'
    ];

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        if ($tenantId !== null) { $this->where('tenant_id', $tenantId); }
        if (!empty($searchTerm)) {
            $this->groupStart()->like('name', $searchTerm)
                        ->orLike('contact_person', $searchTerm)
                        ->orLike('email', $searchTerm)
                        ->orLike('phone', $searchTerm)
                        ->orLike('address', $searchTerm)->groupEnd();
        }
        return $this;
    }
}
