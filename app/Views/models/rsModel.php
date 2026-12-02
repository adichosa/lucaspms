<?php
namespace App\Models;

use CodeIgniter\Model;

class RsModel extends Model
{
    protected $table = 'rs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date_requested',
        'date_needed','project_id','jo_id','requested_by',
        'prepared_by','approved_by','purpose','created_by','rs_no',
        'gas_station_id','equipment_id','equipment_operator_id',
        'cancelled','date_cancelled','editable'
    ];

    public function search($project='', $searchTerm = '')
    {
        if (!empty($searchTerm) && $project!='') {   
            $rs = $this->select('rs.*, projects.code')  
                ->join('projects', 'projects.id = rs.project_id', 'LEFT')
                ->where(['rs.project_id'=>$project])
                ->like('rs.rs_no', $searchTerm)
                ->groupBy('rs.id')
                ->orderBy('projects.code', 'ASC')
                ->orderBy('rs.rs_no', 'DESC')
                ->paginate(10);

            if (empty($rs)){
                $rs = $this->select('rs.id, rs.rs_no, rs.date_requested, rs.date_needed, rs.jo_id, rs.cancelled, rs.date_cancelled, jo.project_id AS project_id, projects.code')  
                    ->join('jo', 'jo.id=rs.jo_id', 'LEFT')
                    ->join('projects', 'projects.id = jo.project_id')
                    ->where(['jo.project_id'=>$project])
                    ->like('rs.rs_no', $searchTerm)
                    ->groupBy('rs.id')
                    ->orderBy('projects.code', 'ASC')
                    ->orderBy('rs.rs_no', 'DESC')
                    ->paginate(10);

                    if (empty($rs)){
                        $rs = $this->select('rs.*, projects.code')                              
                            ->join('projects', 'projects.id = rs.project_id')
                            ->join('rs_detail', 'rs_detail.rs_id=rs.id', 'LEFT')
                            ->join('items', 'items.id=rs_detail.item_id', 'LEFT')
                            ->where(['rs.project_id'=>$project])
                            ->groupStart()
                                ->like('items.name', $searchTerm)
                                ->orLike('items.description', $searchTerm)
                            ->groupEnd()
                            ->groupBy('rs.id')
                            ->orderBy('projects.code', 'ASC')
                            ->orderBy('rs.rs_no', 'DESC')
                            ->paginate(10);
                    }
                
            }
            return $rs;           


        }else if (!empty($searchTerm) && $project==''){
            return $this->select('rs.*, projects.code')
                ->join('projects','projects.id=rs.project_id','LEFT')
                ->join('rs_detail','rs_detail.rs_id=rs.id','LEFT')
                ->join('items','items.id=rs_detail.item_id','LEFT')                
                ->groupStart()
                    ->like('rs.rs_no', $searchTerm)
                    ->orLike('items.name', $searchTerm)
                    ->orLike('items.description', $searchTerm)
                ->groupEnd()
                ->groupBy('rs.id')
                ->orderBy('projects.code','ASC')
                ->orderBy('rs.rs_no','DESC')
                ->paginate(10);    

        }else if (empty($searchTerm) && $project!=''){
            return $this->select('rs.*, projects.code')        
                // ->join('jo', 'jo.id=rs.jo_id')        
                ->join('projects','projects.id=rs.project_id','LEFT')
                ->where('rs.project_id', $project)                 
                ->groupBy('rs.id')  
                ->orderBy('projects.code','ASC')
                ->orderBy('rs.rs_no','DESC')
                ->paginate(10);   

            

        }else{
            return $this->select('rs.*, projects.code')
                ->join('projects','projects.id=rs.project_id')
                ->orderBy('projects.code','ASC')
                ->orderBy('rs.rs_no','DESC')
                ->paginate(10);   
        }
        
    }
}
