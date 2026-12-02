<?php
namespace App\Models;
use CodeIgniter\Model;

class ManualdetailModel extends Model
{
    protected $table = 'manual_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'manual_id','qty','remarks','supplier_id',
        'ref_no','item_id','unit_price','stockcard_detail_id'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)->findAll();
        
    }
}
