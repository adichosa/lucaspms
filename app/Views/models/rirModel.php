<?php

namespace App\Models;

use CodeIgniter\Model;

class RirModel extends Model
{
    protected $table = 'rir';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date', 'page_no',
        'date_received', 'project_id', 'inspected_by','approved_by','created_by',
        'po_id','dr_no','mrs_no','mrs_date','control_no',
        'cancelled','date_cancelled','editable'
    ];

    public function search($project='', $searchTerm = '')
    {
        if (!empty($searchTerm) && $project!='') {             

            return $this->select('rir.*, projects.code, po.supplier_id, po.po_no,rs.rs_no,rs.project_id AS rs_project_id, jo.project_id AS jo_project_id')
                ->join('po','po.id=rir.po_id','LEFT')
                ->join('rs','rs.id=po.rs_id','LEFT')
                ->join('jo', 'jo.id = rs.jo_id','LEFT') 
                ->join('projects','projects.id=rs.project_id','LEFT')
                ->join('rs_detail','rs_detail.rs_id=rs.id','LEFT')
                ->join('items','items.id=rs_detail.item_id','LEFT')
                ->groupStart()
                    ->groupStart()
                        // if rs.project_id = 0, use jo.project_id
                        ->where('rs.project_id', 0)
                        ->where('jo.project_id', $project)
                    ->groupEnd()

                    ->orGroupStart()
                        // otherwise use rs.project_id
                        ->where('rs.project_id !=', 0)
                        ->where('rs.project_id', $project)
                    ->groupEnd()
                ->groupEnd()

                // Search filtering
                ->groupStart()
                    // ->like('rs.rs_no', $searchTerm)
                    // ->orLike('po.po_no', $searchTerm)                                
                    ->like('rir.control_no', $searchTerm)
                    ->orLike('items.name', $searchTerm)
                    ->orLike('items.description', $searchTerm)
                ->groupEnd()
                ->groupBy(['rir.control_no','po.po_no']) 
                ->orderBy('rir.control_no','DESC'); 


        }else if (!empty($searchTerm) && ($project ==0 || $project == '')) {             

            return $this->select('rir.*, projects.code, po.supplier_id, po.po_no,rs.rs_no,rs.project_id AS rs_project_id, jo.project_id AS jo_project_id')
                ->join('po','po.id=rir.po_id','LEFt')
                ->join('rs','rs.id=po.rs_id','LEFt')
                ->join('jo', 'jo.id = rs.jo_id','LEFT') 
                ->join('rs_detail','rs_detail.rs_id=rs.id','LEFT')
                ->join('items','items.id=rs_detail.item_id','LEFT')
                ->join('projects','projects.id=rs.project_id','LEFt')   
                ->groupStart()
                    // ->like('rs.rs_no', $searchTerm)                    
                    // ->orLike('po.po_no', $searchTerm)                                
                    ->like('rir.control_no', $searchTerm)
                    ->orLike('items.name', $searchTerm)
                    ->orLike('items.description', $searchTerm)
                ->groupEnd() 
                ->groupBy(['rir.control_no','po.po_no']) 
                // ->orderBy('rir.date_received','DESC')
                ->orderBy('rir.control_no','DESC'); 
        }else if (empty($searchTerm) && $project !=0) {             

            return $this->select('rir.*, projects.code, po.supplier_id, po.po_no,rs.rs_no,rs.project_id AS rs_project_id, jo.project_id AS jo_project_id')
                ->join('po','po.id=rir.po_id','LEFt')
                ->join('rs','rs.id=po.rs_id','LEFt')                  
                ->join('jo', 'jo.id = rs.jo_id','LEFT') 
                ->join('projects','projects.id=rs.project_id','LEFt')       
                ->where('projects.id',$project)      
                ->groupBy(['rir.control_no','po.po_no']) 
                // ->orderBy('rir.date_received','DESC')
                ->orderBy('rir.control_no','DESC');

        }else{
            return $this->select('rir.*, projects.code, po.supplier_id, po.po_no,rs.rs_no,rs.project_id AS rs_project_id, jo.project_id AS jo_project_id')
                ->join('po','po.id=rir.po_id','left')
                ->join('rs','rs.id=po.rs_id','left')
                ->join('jo', 'jo.id = rs.jo_id','LEFT') 
                ->join('projects','projects.id=rs.project_id', 'left')
                ->groupBy(['rir.control_no','po.po_no'])
                // ->orderBy('rir.date_received','DESC')
                ->orderBy('rir.control_no','DESC');
                            
                
        }
        return $this; // No search term, return all records
    }
}
