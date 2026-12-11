<?php

namespace App\Models;

use App\Models\AuditableModel;

class ItemModel extends AuditableModel
{
    protected $table = 'items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'description',
        'sku',
        'category_id',
        'unit_id',
        'unit_price',
        'brand_id',
        'model_id',
        'type',
        'tenant_id'
    ];

    public function search($searchTerm = '', $tenantId = null)
    {
        $builder = $this->where('tenant_id', $tenantId);

        // Preserve existing rule: exclude BOQ items.
        $builder->groupStart()
            ->where('type !=', 'BOQ')
            ->orWhere('type', null)
            ->groupEnd();

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('name', $searchTerm)
                ->orLike('description', $searchTerm)
                ->orLike('sku', $searchTerm)
                ->groupEnd();
        }

        return $builder
            ->orderBy('name', 'ASC')
            ->orderBy('description', 'ASC');
    }
}
