<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipmentModel extends Model
{
    protected $table = 'equipments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code', 'name', 'plate_no', 'renewal_schedule',
        'status','actual_renewal_date','created_at',
        'created_by','renewable','tenant_id'
    ];

    public function search($searchTerm = '', ?int $tenantId = null)
    {
        if ($tenantId !== null) { $this->where('tenant_id', $tenantId); }
        if (!empty($searchTerm)) {
            $this->groupStart()->like('code', $searchTerm)
                        ->orLike('name', $searchTerm)
                        ->orLike('plate_no', $searchTerm)->groupEnd();
        }
        return $this;
    }

    
}
