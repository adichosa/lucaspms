<?php

namespace App\Models;

use CodeIgniter\Model;

class JoModel extends Model
{
    protected $table = 'jo';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date',
        'project_id','date','jo_no', 'driver_id','equipment_id',
        'project_engineer_id','problems_encountered','inspected_by',
        'est_days_for_repair','details_of_work_done','conducted_by',
        'date_started', 'date_completed', 'time_started','time_completed',
        'trial_run','cancelled','date_cancelled',
        'created_at','created_by','modified_at','modified_by',
        'est_days_for_repair_unit','editable'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('jo.*, projects.code')
                ->join('projects','projects.id=jo.project_id')
                ->join('equipments','equipments.id=jo.equipment_id')
                ->like('equipments.plate_no', $searchTerm)   
                ->orLike('projects.code', $searchTerm)
                ->orLike('jo.jo_no', $searchTerm)
                ->orderBy('jo.date','ASC')
                ->orderBy('jo.jo_no','DESC');     
        }
        return $this->orderBy('date','DESC') 
            ->orderBy('jo.jo_no','DESC');// No search term, return all records
    }

    public function history($id,$start=null,$end=null)
    {
        if (($start!=null) && ($end!=null)) {            
            
            return $this->select('jo.*')
                ->where('equipment_id', $id)
                ->where('`date` >=', $start)
                ->where('`date` <=', $end)
                ->orderBy('date','DESC');                

        }
        return $this->select('jo.*')
            ->where('equipment_id', $id)
            ->orderBy('date','DESC');
    }
}
