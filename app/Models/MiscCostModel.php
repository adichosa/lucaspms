<?php

namespace App\Models;

use App\Models\AuditableModel;

class MiscCostModel extends AuditableModel
{
    protected $table = 'misc_cost';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','date','grand_total','approved_by', 'invoice_no',
        'created_at','created_by','modified_at','modified_by','tenant_id'
    ];

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        $builder = $this->select('misc_cost.*, projects.code')
            ->join(
                'projects',
                'projects.id = misc_cost.project_id AND projects.tenant_id = misc_cost.tenant_id'
            );

        if ($tenantId !== null) {
            $builder->where('misc_cost.tenant_id', $tenantId);
        }

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('misc_cost.reference', $searchTerm)
                ->orLike('projects.code', $searchTerm)
                ->groupEnd();
        }

        return $builder;
    }
}
