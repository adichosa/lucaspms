<?php

namespace App\Models;

use App\Models\AuditableModel;

class PoModel extends AuditableModel
{
    protected $table = 'po';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date',
        'delivery_date','project_id', 'prepared_by','approved_by',
        'created_by', 'rs_id','po_no','supplier_id','terms','remarks',
        'cancelled', 'date_cancelled', 'discount','other_fees','editable',
        'tenant_id'
    ];

    // public function search($searchTerm = '', $status='')
    // {
    //     if (!empty($searchTerm)) {   
    //         log_message('debug','Querying Po with search criteria...');
    //         $builder = $this->select("
    //                 po.*,
    //                 rs.rs_no,projects.code,suppliers.name,
    //                 SUM(po_detail.qty) AS total_requested,
    //                 SUM(po_detail.qty_delivered) AS total_ordered,
    //                 CASE
    //                     WHEN po.cancelled = 1 THEN 'Cancelled'
    //                     WHEN COALESCE(SUM(po_detail.qty_delivered), 0) >= COALESCE(SUM(po_detail.qty), 0) THEN 'Completed'
    //                     ELSE 'Pending'
    //                 END AS status
    //             ")
    //             ->join('rs','po.rs_id=rs.id')
    //             ->join('po_detail', 'po_detail.po_id = po.id', 'LEFT')  
    //             ->join('suppliers','po.supplier_id=suppliers.id')
    //             ->join('projects','projects.id=rs.project_id')  
    //             ->join('items','items.id=po_detail.item_id','LEFT') 
    //             ->like('po.po_no', $searchTerm) 
    //             ->orLike('suppliers.name', $searchTerm)
    //             ->orLike('projects.code', $searchTerm)
    //             ->orLike('items.name', $searchTerm)
    //             ->orLike('items.description', $searchTerm) 
    //             // ->groupBy('po.po_no')
    //             ->groupBy(['po.id', 'po.po_no', 'projects.code'])
    //             ->orderBy('po.po_no', 'DESC'); 

    //         if (! empty($status)) {
    //             $builder->havingIn(
    //                 'LOWER(status)',
    //                 array_map('trim', explode(',', strtolower($status)))
    //             );
    //         }

    //         return $builder->paginate(10); 

    //     }else{
    //         log_message('debug','Querying Po without search criteria...');
    //         $builder = $this->select("
    //                 po.*,
    //                 rs.rs_no,projects.code,suppliers.name,
    //                 SUM(po_detail.qty) AS total_requested,
    //                 SUM(po_detail.qty_delivered) AS total_ordered,
    //                 CASE
    //                     WHEN po.cancelled = 1 THEN 'Cancelled'
    //                     WHEN COALESCE(SUM(po_detail.qty_delivered), 0) >= COALESCE(SUM(po_detail.qty), 0) THEN 'Completed'
    //                     ELSE 'Pending'
    //                 END AS status
    //             ")
    //             ->join('rs','po.rs_id=rs.id')
    //             ->join('po_detail', 'po_detail.po_id = po.id', 'LEFT')  
    //             ->join('suppliers','po.supplier_id=suppliers.id')
    //             ->join('projects','projects.id=rs.project_id')  
    //             ->groupBy('po.po_no')
    //             ->orderBy('po.po_no', 'DESC'); 

    //         if (! empty($status)) {
    //             $builder->havingIn(
    //                 'LOWER(status)',
    //                 array_map('trim', explode(',', strtolower($status)))
    //             );
    //         }

    //         return $builder->paginate(10); 

    //     }
    // }


    public function search($searchTerm = '', $status = '', $tenantId = 0)
    {
        if ($tenantId <= 0) {
            return [];
        }

        log_message('debug', 'Querying PO for tenant: ' . $tenantId);

        $builder = $this->select("
                po.*,
                GROUP_CONCAT(DISTINCT rs.rs_no ORDER BY rs.rs_no SEPARATOR ', ') AS rs_no,
                projects.code,
                suppliers.name,
                SUM(po_detail.qty) AS total_requested,
                SUM(po_detail.qty_delivered) AS total_ordered,
                CASE
                    WHEN po.cancelled = 1 THEN 'Cancelled'
                    WHEN COALESCE(SUM(po_detail.qty_delivered), 0) >= COALESCE(SUM(po_detail.qty), 0) THEN 'Completed'
                    ELSE 'Pending'
                END AS status
            ")
            ->join(
                    'po_rs',
                    'po_rs.po_id = po.id AND po_rs.tenant_id = ' . (int) $tenantId
                )
                ->join(
                    'rs',
                    'rs.id = po_rs.rs_id AND rs.tenant_id = ' . (int) $tenantId
                )
            ->join('po_detail', 'po_detail.po_id = po.id AND po_detail.tenant_id = ' . (int) $tenantId, 'LEFT')
            ->join('suppliers', 'po.supplier_id = suppliers.id AND suppliers.tenant_id = ' . (int) $tenantId)
            ->join('projects', 'projects.id = rs.project_id AND projects.tenant_id = ' . (int) $tenantId)
            ->join('items', 'items.id = po_detail.item_id AND items.tenant_id = ' . (int) $tenantId, 'LEFT')
            ->where('po.tenant_id', $tenantId);

        // Group search conditions to prevent OR conditions bypassing tenant isolation
        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('po.po_no', $searchTerm)
                ->orLike('suppliers.name', $searchTerm)
                ->orLike('projects.code', $searchTerm)
                ->orLike('items.name', $searchTerm)
                ->orLike('items.description', $searchTerm)
                ->groupEnd();
        }

        $builder->groupBy(['po.id', 'po.po_no', 'projects.code'])
            ->orderBy('po.po_no', 'DESC');

        if (!empty($status)) {
            $builder->havingIn(
                'LOWER(status)',
                array_map('trim', explode(',', strtolower($status)))
            );
        }

        return $builder->paginate(10);
    }

}
