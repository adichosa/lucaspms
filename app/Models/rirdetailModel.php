<?php

namespace App\Models;

use App\Models\AuditableModel;

class RirdetailModel extends AuditableModel
{
    protected $table = 'rir_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'rir_id','qty','item_id','price','amount','stockcard_detail_id','tenant_id'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)->findAll();        
    }
}
