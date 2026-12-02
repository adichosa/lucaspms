<?php

namespace App\Models;

use CodeIgniter\Model;

class rirdispenseFifoModel extends Model
{
    protected $table = 'rir_dispense_fifo';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'stockcard_detail_id','wrs_id','rir_id','qty_released'
    ];


    public function getQtyReleased($id){
        return $this->select('SUM(qty_released) AS total_qty_released')
            ->groupBy('stockcard_detail_id')
            ->where(['stockcard_detail_id'=>$id])
            ->where('qty_released !=', 0)
            ->findAll();
    }
}
