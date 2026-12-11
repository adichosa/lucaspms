<?php
namespace App\Models;

use App\Models\AuditableModel;

class JodetailModel extends AuditableModel
{
    protected $table = 'jo_detail';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tenant_id',
        'jo_id',
        'qty',
        'item_id'
    ];

    public function search($field, $value, $tenantId = 0)
    {
        if ((int) $tenantId <= 0) {
            return [];
        }

        $allowedSearchFields = [
            'id',
            'jo_id',
            'item_id'
        ];

        if (!in_array($field, $allowedSearchFields, true)) {
            return [];
        }

        return $this->where('tenant_id', $tenantId)
            ->where($field, $value)
            ->findAll();
    }
}
