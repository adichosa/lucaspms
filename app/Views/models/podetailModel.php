<?php
namespace App\Models;
use CodeIgniter\Model;

class PodetailModel extends Model
{
    protected $table = 'po_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'po_id','qty','item_id','price','amount','qty_delivered'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)->findAll();        
    }
}
