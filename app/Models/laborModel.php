<?php

namespace App\Models;

use App\Models\AuditableModel;

class LaborModel extends AuditableModel
{
    protected $table = 'labor';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'project_id','date','from','to',
        'project_engineer_id','foreman_id','amount','approved_by',
        'created_at','created_by','modified_at','modified_by'
    ];


    public function search($project, $searchTerm = '')
    {
        if (!empty($searchTerm) && $project!='') { 
            return $this->select('labor.*, projects.code')
                ->join('projects','projects.id=labor.project_id')
                ->where('projects.id', $project);
                 

        }else if (!empty($searchTerm) && $project =='') {
            return $this->select('labor.*, projects.code')
                ->join('projects','projects.id=labor.project_id');               
               

        }else if (empty($searchTerm) && $project !='') {  
            return $this->select('labor.*, projects.code')
                ->join('projects','projects.id=labor.project_id')
                ->where('projects.id', $project);  
        }

        // return $this; // No search term, return all records
    }
}
