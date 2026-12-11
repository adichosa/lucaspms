<?php

namespace App\Models;

use App\Models\AuditableModel;

class WrsdetailModel extends AuditableModel
{
    protected $table = 'wrs_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'wrs_id',
        'qty_requested',
        'qty_released',
        'remarks',
        'item_id',
        'stockcard_detail_id',
        'destination_stockcard_detail_id',
        'tenant_id'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)
        ->join('items','items.id=wrs_detail.item_id','RIGHT')
        ->orderBy('items.description', 'ASC')
        ->findAll();
        
    }
}
