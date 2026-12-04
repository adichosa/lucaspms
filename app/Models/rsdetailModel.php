<?php

namespace App\Models;

use CodeIgniter\Model;

class RsdetailModel extends Model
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
