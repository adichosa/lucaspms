<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipmentOperatorModel extends Model
{
    protected $table = 'equipment_operators';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'address', 'contact_no'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('name', $searchTerm)                        
                        ->orLike('address', $searchTerm)
                        ->orLike('contact_no', $searchTerm);                        
        }
        return $this; // No search term, return all records
    }
}
