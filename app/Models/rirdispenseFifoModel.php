<?php

namespace App\Models;

use App\Models\AuditableModel;

class rirdispenseFifoModel extends AuditableModel
{
    protected $table = 'rir_dispense_fifo';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'stockcard_detail_id','wrs_id','rir_id','qty_released', 'tenant_id'
    ];


    // public function getQtyReleased($id){
    //     return $this->select('SUM(qty_released) AS total_qty_released')
    //         ->groupBy('stockcard_detail_id')
    //         ->where(['stockcard_detail_id'=>$id])
    //         ->where('qty_released !=', 0)
    //         ->findAll();
    // }

    public function getQtyReleased($stockcardDetailId, $tenantId)
    {
        return $this->select('COALESCE(SUM(qty_released), 0) AS total_qty_released')
            ->where('stockcard_detail_id', $stockcardDetailId)
            ->where('tenant_id', $tenantId)
            ->first();
    }
}
