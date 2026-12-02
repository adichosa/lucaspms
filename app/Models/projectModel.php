<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code','name', 'description','status',
        'client_id','contractor_id','project_location','abc',
        'occ','rcc','variance','noa','ntp','contract_duration',
        'suspension','suspension_date','resumption_date',
        'time_extension','rcd'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->like('name', $searchTerm)
                        ->orLike('code', $searchTerm)
                        ->orLike('description', $searchTerm)
                        ->orLike('status', $searchTerm);
                        

        }
        return $this; // No search term, return all records
    }

    // public function search2($field, $value)
    // {
    //     return $this->where($field, $value)                                      
    //                 ->findAll();
    // }
}
