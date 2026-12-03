<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'form_name','doc_no','rev_no','eff_date'
    ];

    public function search($searchTerm = '')    {
        
        return $this; // No search term, return all records
    }
}
