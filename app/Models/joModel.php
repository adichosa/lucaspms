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

    public function search($searchTerm = '', $status='')
    {

        $status = array_map('trim', explode(',', strtolower($status)));
        if (!empty($searchTerm)) {  
            log_message('debug','Querying Jo with searchTerm...');
            
            $builder = $this->select("
                    jo.*,
                    projects.code,
                    CASE
                        WHEN jo.cancelled = 1 THEN 'cancelled'
                        ELSE ''
                    END AS status
                ")
                ->join('projects', 'projects.id = jo.project_id')
                ->join('equipments', 'equipments.id = jo.equipment_id')
                ->groupStart()
                    ->like('equipments.plate_no', $searchTerm)
                    ->orLike('projects.code', $searchTerm)
                    ->orLike('jo.jo_no', $searchTerm)
                ->groupEnd()  ;
  
        }else{
            log_message('debug','Querying Jo without searchTerm...');

            $builder = $this->select("
                    jo.*,
                    projects.code,
                    CASE
                        WHEN jo.cancelled = 1 THEN 'cancelled'
                        ELSE ''
                    END AS status
                ")
                ->join('projects', 'projects.id = jo.project_id')
                ->join('equipments', 'equipments.id = jo.equipment_id');
        }

        if (!empty(array_filter($status))){
            log_message('debug',json_encode($status));
            $builder->groupStart();
            if (in_array('cancelled', $status)) {
                // $builder->orWhere('jo.cancelled', 1);
                $builder->where('jo.cancelled', 1);
            }

            $builder->groupEnd();
        }

        $builder->orderBy('jo.date', 'DESC')
            ->orderBy('jo.jo_no', 'DESC');

        
        return $builder->paginate(10);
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
