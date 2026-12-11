<?php
namespace App\Models;

use CodeIgniter\Model;

class BoqModel extends Model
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
        'components',
        'component_cols',
        'tenant_id'
    ];

    public function search($searchTerm = '', $tenantId = null)
    {
        $builder = $this
            ->where('tenant_id', $tenantId)
            ->where('type', 'BOQ');

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('description', $searchTerm)
                ->orLike('name', $searchTerm)
                ->groupEnd();
        }

        return $builder->orderBy('name', 'ASC');
    }
}
