<?php

namespace App\Models;

use App\Models\AuditableModel;

class LaborPakyawanDailyAllowanceModel extends AuditableModel
{
    protected $table = 'labor_pakyawan_daily_allowance';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'labor_pakyawan_id','pakyaw','no_of_days','rate',
        'ot_hours','ot_rate','ca','late','tenant_id'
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
