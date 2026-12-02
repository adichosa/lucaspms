<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'contact_person', 'email', 'phone', 'address', 'created_at'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('name', $searchTerm)                        
                        ->orLike('email', $searchTerm)
                        ->orLike('phone', $searchTerm)
                        ->orLike('contact_person', $searchTerm)
                        ->orLike('address', $searchTerm);
        }
        return $this; // No search term, return all records
    }
}
