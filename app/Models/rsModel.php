<?php
namespace App\Models;

use App\Models\AuditableModel;

class RsModel extends AuditableModel
{
    protected $table = 'rs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date_requested',
        'date_needed','project_id','jo_id','requested_by',
        'prepared_by','approved_by','purpose','created_by','rs_no',
        'gas_station_id','equipment_id','equipment_operator_id',
        'cancelled','date_cancelled','editable','tenant_id'
        
    ];

    // public function search($project='', $searchTerm = '', $status='')
    // {
    //     if (!empty($searchTerm) && $project!='') {  

    //         log_message('debug','Querying Rs...');
    //         $builder = $this->select("
    //                 rs.*,
    //                 projects.code,
    //                 SUM(rs_detail.qty) AS total_requested,
    //                 SUM(rs_detail.qty_ordered) AS total_ordered,
    //                 CASE
    //                     WHEN rs.cancelled = 1 THEN 'Cancelled'
    //                     WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
    //                     ELSE 'Pending'
    //                 END AS status
    //             ")
    //             ->join('projects', 'projects.id = rs.project_id', 'LEFT')
    //             ->join('rs_detail', 'rs_detail.rs_id = rs.id', 'LEFT')      
    //             ->join('items','items.id=rs_detail.item_id','LEFT')             
    //             ->groupStart()
    //                 ->like('rs.rs_no', $searchTerm)         
    //                 ->orLike('items.name', $searchTerm)
    //                 ->orLike('items.description', $searchTerm)           
    //             ->groupEnd()      
    //             ->where('rs.project_id', $project)          
    //             ->groupBy('rs.id')
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('rs.rs_no', 'DESC');

    //         if (! empty($status)) {
    //             $builder->havingIn(
    //                 'LOWER(status)',
    //                 array_map('trim', explode(',', strtolower($status)))
    //             );
    //         }
    //         $exists = $builder->countAllResults(false);
    //         if ($exists == 0) {
    //             log_message('debug','Query returned empty! Rs is associated to a Jo');
    //             log_message('debug','Querying Jo...');
                
    //             $builder->resetQuery();
    //             $builder = $this->select("
    //                 rs.*,
    //                 projects.code,
    //                 SUM(rs_detail.qty) AS total_requested,
    //                 SUM(rs_detail.qty_ordered) AS total_ordered,
    //                 CASE
    //                     WHEN rs.cancelled = 1 THEN 'Cancelled'
    //                     WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
    //                     ELSE 'Pending'
    //                 END AS status
    //             ")
    //             ->join('jo', 'jo.id = rs.jo_id', 'LEFT')         
    //             ->join('projects', 'projects.id = jo.project_id', 'LEFT')
    //             ->join('rs_detail', 'rs_detail.rs_id = rs.id', 'LEFT')   
    //             ->join('items','items.id=rs_detail.item_id','LEFT')              
    //             ->groupStart()
    //                 ->like('rs.rs_no', $searchTerm)     
    //                 ->orLike('items.name', $searchTerm)
    //                 ->orLike('items.description', $searchTerm)                
    //             ->groupEnd()      
    //             ->where('jo.project_id', $project)          
    //             ->groupBy('rs.id')
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('rs.rs_no', 'DESC');

    //             if (! empty($status)) {
    //                 $builder->havingIn(
    //                     'LOWER(status)',
    //                     array_map('trim', explode(',', strtolower($status)))
    //                 );
    //             }
                
    //         }
             
    //         return $builder->paginate(10);         

    //     //No project specified. Only searchTerm
    //     }else if (!empty($searchTerm) && $project==''){
    //         $builder = $this->select("
    //                 rs.*,
    //                 projects.code,
    //                 SUM(rs_detail.qty) AS total_requested,
    //                 SUM(rs_detail.qty_ordered) AS total_ordered,
    //                 CASE
    //                     WHEN rs.cancelled = 1 THEN 'Cancelled'
    //                     WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
    //                     ELSE 'Pending'
    //                 END AS status
    //             ")
    //             ->join('projects', 'projects.id = rs.project_id', 'LEFT')
    //             ->join('rs_detail', 'rs_detail.rs_id = rs.id', 'LEFT')
    //             ->join('items','items.id=rs_detail.item_id','LEFT')   
    //             ->groupStart()
    //                 ->like('rs.rs_no', $searchTerm)
    //                 ->orLike('items.name', $searchTerm)
    //                 ->orLike('items.description', $searchTerm)
    //             ->groupEnd()                
    //             ->groupBy('rs.id')
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('rs.rs_no', 'DESC');

    //         if (! empty($status)) {
    //             $builder->havingIn(
    //                 'LOWER(status)',
    //                 array_map('trim', explode(',', strtolower($status)))
    //             );
    //         }
    //         return $builder->paginate(10);


    //     }else if (empty($searchTerm) && $project!=''){            
    //         $builder = $this->select("
    //                 rs.*,
    //                 projects.code,
    //                 SUM(rs_detail.qty) AS total_requested,
    //                 SUM(rs_detail.qty_ordered) AS total_ordered,
    //                 CASE
    //                     WHEN rs.cancelled = 1 THEN 'Cancelled'
    //                     WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
    //                     ELSE 'Pending'
    //                 END AS status
    //             ")
    //             ->join('projects', 'projects.id = rs.project_id', 'LEFT')
    //             ->join('rs_detail', 'rs_detail.rs_id = rs.id', 'LEFT')
    //             ->where('rs.project_id', $project)
    //             ->groupBy('rs.id')
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('rs.rs_no', 'DESC');

    //         if (! empty($status)) {
    //             $builder->havingIn(
    //                 'LOWER(status)',
    //                 array_map('trim', explode(',', strtolower($status)))
    //             );
    //         }

    //         return $builder->paginate(10);

            

    //     }
        
    // }

    public function search($project = '', $searchTerm = '', $status = '', $tenantId = 0)
    {
        $tenantId = (int) $tenantId;

        if ($tenantId <= 0) {
            return [];
        }

        $applyStatus = function ($builder) use ($status) {
            if (!empty($status)) {
                $builder->havingIn(
                    'LOWER(status)',
                    array_map('trim', explode(',', strtolower($status)))
                );
            }

            return $builder;
        };

        // Search term + project specified
        if (!empty($searchTerm) && $project != '') {

            $builder = $this->select("
                    rs.*,
                    projects.code,
                    SUM(rs_detail.qty) AS total_requested,
                    SUM(rs_detail.qty_ordered) AS total_ordered,
                    CASE
                        WHEN rs.cancelled = 1 THEN 'Cancelled'
                        WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
                        ELSE 'Pending'
                    END AS status
                ")
                ->join(
                    'projects',
                    'projects.id = rs.project_id AND projects.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->join(
                    'rs_detail',
                    'rs_detail.rs_id = rs.id AND rs_detail.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->join(
                    'items',
                    'items.id = rs_detail.item_id AND items.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->groupStart()
                    ->like('rs.rs_no', $searchTerm)
                    ->orLike('items.name', $searchTerm)
                    ->orLike('items.description', $searchTerm)
                ->groupEnd()
                ->where('rs.tenant_id', $tenantId)
                ->where('rs.project_id', $project)
                ->groupBy('rs.id')
                ->orderBy('projects.code', 'ASC')
                ->orderBy('rs.rs_no', 'DESC');

            $this->applyStatusFilter($builder, $status);

            $exists = $builder->countAllResults(false);

            // Fallback: RS associated with a JO
            if ($exists == 0) {

                $this->builder()->resetQuery();

                $builder = $this->select("
                        rs.*,
                        projects.code,
                        SUM(rs_detail.qty) AS total_requested,
                        SUM(rs_detail.qty_ordered) AS total_ordered,
                        CASE
                            WHEN rs.cancelled = 1 THEN 'Cancelled'
                            WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
                            ELSE 'Pending'
                        END AS status
                    ")
                    ->join(
                        'jo',
                        'jo.id = rs.jo_id AND jo.tenant_id = ' . $tenantId,
                        'LEFT'
                    )
                    ->join(
                        'projects',
                        'projects.id = jo.project_id AND projects.tenant_id = ' . $tenantId,
                        'LEFT'
                    )
                    ->join(
                        'rs_detail',
                        'rs_detail.rs_id = rs.id AND rs_detail.tenant_id = ' . $tenantId,
                        'LEFT'
                    )
                    ->join(
                        'items',
                        'items.id = rs_detail.item_id AND items.tenant_id = ' . $tenantId,
                        'LEFT'
                    )
                    ->groupStart()
                        ->like('rs.rs_no', $searchTerm)
                        ->orLike('items.name', $searchTerm)
                        ->orLike('items.description', $searchTerm)
                    ->groupEnd()
                    ->where('rs.tenant_id', $tenantId)
                    ->where('jo.project_id', $project)
                    ->groupBy('rs.id')
                    ->orderBy('projects.code', 'ASC')
                    ->orderBy('rs.rs_no', 'DESC');

                $this->applyStatusFilter($builder, $status);
            }

            return $builder->paginate(10);
        }

        // Search term only
        elseif (!empty($searchTerm) && $project == '') {

            $builder = $this->select("
                    rs.*,
                    projects.code,
                    SUM(rs_detail.qty) AS total_requested,
                    SUM(rs_detail.qty_ordered) AS total_ordered,
                    CASE
                        WHEN rs.cancelled = 1 THEN 'Cancelled'
                        WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
                        ELSE 'Pending'
                    END AS status
                ")
                ->join(
                    'projects',
                    'projects.id = rs.project_id AND projects.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->join(
                    'rs_detail',
                    'rs_detail.rs_id = rs.id AND rs_detail.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->join(
                    'items',
                    'items.id = rs_detail.item_id AND items.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->groupStart()
                    ->like('rs.rs_no', $searchTerm)
                    ->orLike('items.name', $searchTerm)
                    ->orLike('items.description', $searchTerm)
                ->groupEnd()
                ->where('rs.tenant_id', $tenantId)
                ->groupBy('rs.id')
                ->orderBy('projects.code', 'ASC')
                ->orderBy('rs.rs_no', 'DESC');

            $this->applyStatusFilter($builder, $status);

            return $builder->paginate(10);
        }

        // Project only
        elseif (empty($searchTerm) && $project != '') {

            $builder = $this->select("
                    rs.*,
                    projects.code,
                    SUM(rs_detail.qty) AS total_requested,
                    SUM(rs_detail.qty_ordered) AS total_ordered,
                    CASE
                        WHEN rs.cancelled = 1 THEN 'Cancelled'
                        WHEN COALESCE(SUM(rs_detail.qty_ordered), 0) >= COALESCE(SUM(rs_detail.qty), 0) THEN 'Completed'
                        ELSE 'Pending'
                    END AS status
                ")
                ->join(
                    'projects',
                    'projects.id = rs.project_id AND projects.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->join(
                    'rs_detail',
                    'rs_detail.rs_id = rs.id AND rs_detail.tenant_id = ' . $tenantId,
                    'LEFT'
                )
                ->where('rs.tenant_id', $tenantId)
                ->where('rs.project_id', $project)
                ->groupBy('rs.id')
                ->orderBy('projects.code', 'ASC')
                ->orderBy('rs.rs_no', 'DESC');

            $this->applyStatusFilter($builder, $status);

            return $builder->paginate(10);
        }

        return [];
    }

    private function applyStatusFilter($builder, $status)
    {
        if (!empty($status)) {
            $builder->havingIn(
                'LOWER(status)',
                array_map('trim', explode(',', strtolower($status)))
            );
        }
    }
    }
