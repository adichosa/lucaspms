<?php

namespace App\Models;

use App\Models\AuditableModel;

class LaborPakyawanAccomplishmentModel extends AuditableModel
{
    protected $table = 'labor_pakyawan_accomplishment';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'labor_pakyawan_id','activity','qty','unit_id',
        'rate','tenant_id'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            // return $this->select('labor_pakyawan.*, projects.code')
            //     ->join('projects','projects.id=labor_pakyawan.project_id')
            //     ->like('manual.reference', $searchTerm);   
        }
        return $this; // No search term, return all records
    }
}
