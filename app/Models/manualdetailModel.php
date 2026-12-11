<?php
namespace App\Models;
use App\Models\AuditableModel;

class ManualdetailModel extends AuditableModel
{
    protected $table = 'manual_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'manual_id','qty','remarks','supplier_id',
        'ref_no','item_id','unit_price','stockcard_detail_id','tenant_id'
    ];

    public function search($field, $value, ?int $tenantId = null)
    {
        $builder = $this->where($field, $value);
        if ($tenantId !== null) {
            $builder->where('tenant_id', $tenantId);
        }
        return $builder->findAll();
        
    }
}
