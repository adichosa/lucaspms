<?php

namespace App\Models;

use CodeIgniter\Model;

class PoModel extends Model
{
    protected $table = 'po';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date',
        'delivery_date','project_id', 'prepared_by','approved_by',
        'created_by', 'rs_id','po_no','supplier_id','terms','remarks',
        'cancelled', 'date_cancelled', 'discount','other_fees','editable'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('po.*,rs.rs_no,projects.code,suppliers.name')
                ->join('rs','po.rs_id=rs.id','RIGHT')
                ->join('suppliers','po.supplier_id=suppliers.id','RIGHT')
                ->join('projects','projects.id=rs.project_id','RIGHT')                
                ->like('po.po_no', $searchTerm)                    
                // ->orLike('rs.rs_no', $searchTerm)
                ->orLike('suppliers.name', $searchTerm)
                ->orLike('projects.code', $searchTerm)
                ->groupBy('po.po_no')
                ->orderBy('po.po_no', 'DESC'); 

        }else{
            return $this->select('po.*,rs.rs_no,projects.code,suppliers.name')
                ->join('rs','po.rs_id=rs.id')
                ->join('suppliers','po.supplier_id=suppliers.id')
                ->join('projects','projects.id=rs.project_id')  
                ->groupBy('po.po_no')
                ->orderBy('po.po_no', 'DESC'); 
        }
        return $this; // No search term, return all records
    }
}
