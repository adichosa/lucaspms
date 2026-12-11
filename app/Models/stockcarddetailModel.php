<?php

namespace App\Models;

use App\Models\AuditableModel;

class StockcarddetailModel extends AuditableModel
{
    protected $table = 'stock_card_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'stock_card_id','movement_type','ref_no','quantity',
        'unit_price','rir_id','supplier_id','issued_to',
        'remarks','reference','date','meta', 'tenant_id'
    ];

    
    public function search($field, $value, $tenantId = null)
    {
        $builder = $this->where($field, $value);

        if ($tenantId !== null) {
            $builder->where('tenant_id', $tenantId);
        }

        return $builder
            ->orderBy('date', 'ASC')
            ->orderBy('movement_type', 'ASC')
            ->findAll();
    }


    public function getQtyReleased($id){
        return $this->select('SUM(qty_released) AS total_qty_released')
            ->groupBy('stockcard_detail_id')
            ->where(['stockcard_detail_id'=>$id])
            ->findAll();
    }

    public function getStockTotals($id)
    {
        return $this->select('stock_card_id, SUM(quantity) AS total_quantity')
                    ->where(['stock_card_id'=>$id])
                    ->groupBy('stock_card_id')
                    ->findAll();
    }
}
