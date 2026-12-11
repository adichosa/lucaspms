<?php

namespace App\Models;

use App\Models\AuditableModel;

class WrsModel extends AuditableModel
{
    protected $table = 'wrs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date_requested',
        'date_needed','origin_project_id','requested_by',
        'prepared_by','approved_by','purpose','created_by','wrs_no',
        'destination_project_id','editable','tenant_id', 'modified_by'
    ];

    // public function search($project, $searchTerm = '')
    // { 
    //     if (!empty($searchTerm) && $project!='') {      
    //         return $this->select('wrs.*, projects.code')
    //             ->join('projects','projects.id=wrs.origin_project_id','LEFT')
    //             ->join('wrs_detail','wrs_detail.wrs_id=wrs.id','RIGHT')
    //             ->join('items','items.id=wrs_detail.item_id','RIGHT')
    //             ->where('projects.id', $project)
    //             ->groupStart()
    //                 ->like('wrs.wrs_no', $searchTerm) 
    //                 ->orLike('items.name', $searchTerm)
    //                 ->orLike('items.description', $searchTerm)
    //             ->groupEnd() 
    //             ->groupBy('wrs.id')
    //             ->orderBy('wrs.wrs_no', 'DESC');
        
    //     }else if (!empty($searchTerm) && $project =='') {      
    //         return $this->select('wrs.*, projects.code')   
    //             ->join('wrs_detail','wrs_detail.wrs_id=wrs.id','LEFT')
    //             ->join('items','items.id=wrs_detail.item_id','LEFT')             
    //             ->join('projects','projects.id=wrs.origin_project_id')
    //             ->groupStart()
    //                 ->like('wrs.wrs_no', $searchTerm) 
    //                 ->orLike('items.name', $searchTerm)
    //                 ->orLike('items.description', $searchTerm)
    //             ->groupEnd() 
    //             ->groupBy('wrs.id')
    //             ->orderBy('wrs.wrs_no', 'DESC');

    //     }else if (empty($searchTerm) && $project !='') {      
    //         return $this->select('wrs.*, projects.code')
    //             ->join('projects','projects.id=wrs.origin_project_id','LEFT')
    //             ->where('projects.id', $project)
    //             ->groupBy('wrs.id')
    //             ->orderBy('wrs.wrs_no', 'DESC');

    //     }else{
    //         return $this->select('wrs.*, projects.code')
    //             ->join('projects','projects.id=wrs.origin_project_id')
    //             ->groupBy('wrs.id')
    //             ->orderBy('wrs.wrs_no', 'DESC');
                
    //     }

    //     return $this; // No search term, return all records
    // }


    public function search($project, $searchTerm = '', $tenantId = null)
    {
        $builder = $this->select('wrs.*, projects.code')
            ->join(
                'projects',
                'projects.id = wrs.origin_project_id AND projects.tenant_id = wrs.tenant_id',
                'LEFT'
            )
            ->join(
                'wrs_detail',
                'wrs_detail.wrs_id = wrs.id AND wrs_detail.tenant_id = wrs.tenant_id',
                'LEFT'
            )
            ->join(
                'items',
                'items.id = wrs_detail.item_id AND items.tenant_id = wrs.tenant_id',
                'LEFT'
            )
            ->where('wrs.tenant_id', (int) $tenantId);

        if (!empty($project)) {
            $builder->where('wrs.origin_project_id', (int) $project);
        }

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('wrs.wrs_no', $searchTerm)
                ->orLike('items.name', $searchTerm)
                ->orLike('items.description', $searchTerm)
                ->groupEnd();
        }

        return $builder
            ->groupBy('wrs.id')
            ->orderBy('wrs.wrs_no', 'DESC');
    }

}
