<?php
namespace App\Models;
use App\Models\AuditableModel;

class PodetailModel extends AuditableModel
{
    protected $table = 'po_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'po_id','qty','item_id','price','amount','qty_delivered','tenant_id','rs_id'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)->findAll();        
    }
}
