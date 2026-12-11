<?php

namespace App\Models;
use App\Models\AuditableModel;

class FormModel extends AuditableModel
{
    protected $table = 'forms';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name'];

    public function search_by($field,$value)
    {
        return $this->like($field, $value);
        
    }
}
