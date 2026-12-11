<?php

namespace App\Models;

use App\Models\AuditableModel;

class LaborPakyawanModel extends AuditableModel
{
    protected $table = 'labor_pakyawan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','date','payroll_from','payroll_to',
        'pakyawan_leader_id','retention','ca','approved_by',
        'grand_total',
        'created_at','created_by','modified_at','modified_by','tenant_id'
    ];

    public function search($project = '', ?int $tenantId = null)
    {
        $builder = $this->select('labor_pakyawan.*, projects.code')
            ->join(
                'projects',
                'projects.id = labor_pakyawan.project_id AND projects.tenant_id = labor_pakyawan.tenant_id'
            );

        if ($tenantId !== null) {
            $builder->where('labor_pakyawan.tenant_id', $tenantId);
        }

        if (!empty($project)) {
            $builder->where('labor_pakyawan.project_id', $project);
        }

        return $builder->orderBy('labor_pakyawan.payroll_from', 'DESC');
    }
}
