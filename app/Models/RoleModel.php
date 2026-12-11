<?php

namespace App\Models;
use App\Models\AuditableModel;

class RoleModel extends AuditableModel
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'privileges'];

    public function search_by($field,$value)
    {
        return $this->like($field, $value);
        
    }
}
