<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'contact_person', 'email', 'phone', 'address', 'created_at','terms'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('name', $searchTerm)
                        ->orLike('contact_person', $searchTerm)
                        ->orLike('email', $searchTerm)
                        ->orLike('phone', $searchTerm)
                        ->orLike('address', $searchTerm);
        }
        return $this; // No search term, return all records
    }
}
