<?php

namespace App\Models;

use App\Models\AuditableModel;

class RsdetailModel extends AuditableModel
{
    protected $table = 'rs_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'rs_id','qty','remarks',
        'item_id','price','amount',
        'qty_ordered','unit_id',
        'tenant_id'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)->findAll();
        
    }
}
