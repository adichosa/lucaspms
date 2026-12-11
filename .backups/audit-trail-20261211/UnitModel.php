<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table = 'units';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'description','tenant_id'
    ];

    public function search($searchTerm = '', $tenantId = null)
    {
        $builder = $this->where('tenant_id', $tenantId);

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('name', $searchTerm)
                ->orLike('description', $searchTerm)
                ->groupEnd();
        }

        return $builder
            ->orderBy('name', 'ASC')
            ->orderBy('description', 'ASC');
    }
}
