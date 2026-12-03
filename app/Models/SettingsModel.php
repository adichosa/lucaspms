<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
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