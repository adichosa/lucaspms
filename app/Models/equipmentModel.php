<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipmentModel extends Model
{
    protected $table = 'equipments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code', 'name', 'plate_no', 'renewal_schedule',
        'status','actual_renewal_date','created_at',
        'created_by','renewable'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('code', $searchTerm)                        
                        ->orLike('name', $searchTerm)
                        ->orLike('plate_no', $searchTerm);                        
        }
        return $this; // No search term, return all records
    }

    
}
