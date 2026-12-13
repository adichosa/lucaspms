<?php
namespace App\Models;
use App\Models\AuditableModel;

class JoModel extends AuditableModel
{
    protected $table = 'jo';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tenant_id',
        'document_no',
        'revision_no',
        'effectivity_date',
        'project_id',
        'date',
        'jo_no',
        'driver_id',
        'equipment_id',
        'project_engineer_id',
        'problems_encountered',
        'inspected_by',
        'est_days_for_repair',
        'details_of_work_done',
        'conducted_by',
        'date_started',
        'date_completed',
        'time_started',
        'time_completed',
        'trial_run',
        'cancelled',
        'date_cancelled',
        'created_at',
        'created_by',
        'modified_at',
        'modified_by',
        'est_days_for_repair_unit',
        'editable'
    ];

    
    public function search($searchTerm = '', $status = '', $tenantId = 0)
    {
        if ((int) $tenantId <= 0) {
            return [];
        }

        $statuses = array_filter(
            array_map('trim', explode(',', strtolower((string) $status)))
        );

        $builder = $this->select("
                jo.*,
                projects.code,
                CASE
                    WHEN jo.cancelled = 1 THEN 'cancelled'
                    ELSE ''
                END AS status
            ")
            ->join(
                'projects',
                'projects.id = jo.project_id
                AND projects.tenant_id = jo.tenant_id'
            )
            ->join(
                'equipments',
                'equipments.id = jo.equipment_id
                AND equipments.tenant_id = jo.tenant_id'
            )
            ->where('jo.tenant_id', (int) $tenantId);

        // Search
        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('equipments.plate_no', $searchTerm)
                ->orLike('projects.code', $searchTerm)
                ->orLike('jo.jo_no', $searchTerm)
            ->groupEnd();
        }

        // Status filter
        if (in_array('cancelled', $statuses, true)) {
            $builder->where('jo.cancelled', 1);
        } elseif (in_array('active', $statuses, true)) {
            $builder->where('jo.cancelled', 0);
        }

        return $builder
            ->orderBy('jo.date', 'DESC')
            ->orderBy('jo.jo_no', 'DESC')
            ->paginate(10);
    }
    
    public function history($id, $start = null, $end = null, $tenantId = 0, $search = '', $status = 'all')
    {
        if ((int) $tenantId <= 0 || (int) $id <= 0) {
            return $this->where('jo.id', 0);
        }

        // Verify equipment belongs to the active tenant
        $equipmentExists = $this->db->table('equipments')
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->countAllResults();

        if (!$equipmentExists) {
            return $this->where('jo.id', 0);
        }

        $builder = $this->select('jo.*')
            ->where('jo.tenant_id', $tenantId)
            ->where('jo.equipment_id', $id);

        if ($start !== null) {
            $builder->where('jo.date >=', $start);
        }
        if ($end !== null) {
            $builder->where('jo.date <=', $end);
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('jo.jo_no', $search)
                ->orLike('jo.problems_encountered', $search)
                ->orLike('jo.details_of_work_done', $search)
            ->groupEnd();
        }
        if ($status === 'active') {
            $builder->where('jo.cancelled', 0);
        } elseif ($status === 'cancelled') {
            $builder->where('jo.cancelled', 1);
        }

        return $builder->orderBy('jo.date', 'DESC')->orderBy('jo.id', 'DESC');
    }

}
