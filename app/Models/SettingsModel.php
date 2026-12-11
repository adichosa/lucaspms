<?php

namespace App\Models;

use App\Models\AuditableModel;

class SettingsModel extends AuditableModel
{
    protected $table = 'settings';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'form_name',
        'doc_no',
        'rev_no',
        'eff_date',
        'tenant_id'
    ];

    public function getTenantSettings(int $tenantId)
    {
        return $this->where('tenant_id', $tenantId)
                    ->findAll();
    }

    public function search($searchTerm = '')
    {
        return $this;
    }
}