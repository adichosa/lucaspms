<?php

namespace App\Models;

use CodeIgniter\Model;

class ManualModel extends Model
{
    protected $table = 'manual';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','date','reference','dr_no',
        'invoice_no','po_no','or_no',
        'created_at','created_by','modified_at','modified_by','tenant_id'
    ];

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        if ($tenantId !== null) {
            $this->where('manual.tenant_id', $tenantId);
        }

        if (!empty($searchTerm)) {
            return $this->select('manual.*, projects.code')
                ->join(
                    'projects',
                    'projects.id = manual.project_id AND projects.tenant_id = manual.tenant_id'
                )
                ->like('manual.reference', $searchTerm);
        }
        return $this;
    }
}
