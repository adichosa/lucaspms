<?php

namespace App\Models;

use CodeIgniter\Model;

class LaborPakyawanModel extends Model
{
    protected $table = 'labor_pakyawan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','date','payroll_from','payroll_to',
        'pakyawan_leader_id','retention','ca','approved_by',
        'grand_total',
        'created_at','created_by','modified_at','modified_by'
    ];

    public function search($project = '')
    {
        if (!empty($project)) {           

            return $this->select('labor_pakyawan.*, projects.code')
                ->join('projects','projects.id=labor_pakyawan.project_id')
                ->where('projects.id', $project);   
        }
        
    }
}
