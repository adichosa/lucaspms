<?php
namespace App\Models;
use CodeIgniter\Model;

class JodetailModel extends Model
{
    protected $table = 'jo_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'jo_id','qty','item_id'
    ];

    public function search($field,$value)
    {
        return $this->where($field, $value)->findAll();
        
    }
}
